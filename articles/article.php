<?php
session_start();
require_once __DIR__ . '/../bd.php';

$id_art = isset($_GET['id_art']) ? (int)$_GET['id_art'] : 0;
if ($id_art <= 0) { header('Location: ../index.php'); exit; }

function starsText(int $n): string {
  $s = '';
  for ($i=1;$i<=5;$i++) $s .= ($i <= $n ? '⭐' : '☆');
  return $s;
}

try {
  $bdd = getBD();

  // article
  $stmt = $bdd->prepare("SELECT id_art, nom, quantite, prix, url_photo, description FROM Articles WHERE id_art = :id LIMIT 1");
  $stmt->execute([':id' => $id_art]);
  $article = $stmt->fetch();
  if (!$article) { header('Location: ../index.php'); exit; }

  // stats notes + répartition
  $stmt = $bdd->prepare("
    SELECT 
      AVG(note) AS avg_note,
      COUNT(*) AS nb,
      SUM(note=5) AS n5,
      SUM(note=4) AS n4,
      SUM(note=3) AS n3,
      SUM(note=2) AS n2,
      SUM(note=1) AS n1
    FROM Commentaires
    WHERE id_art = :id
  ");
  $stmt->execute([':id' => $id_art]);
  $stats = $stmt->fetch();

  $avg_note = $stats && $stats['avg_note'] !== null ? (float)$stats['avg_note'] : null;
  $nb_note = $stats ? (int)$stats['nb'] : 0;

  // achat ? (pour commenter)
  $peutCommenter = false;
  if (isset($_SESSION['client'])) {
    $stmt = $bdd->prepare("SELECT id_commande FROM Commandes WHERE id_client = :c AND id_art = :a LIMIT 1");
    $stmt->execute([':c' => (int)$_SESSION['client']['id_client'], ':a' => $id_art]);
    $peutCommenter = (bool)$stmt->fetch();
  }

  // commentaires + nb likes
  $stmt = $bdd->prepare("
    SELECT 
      c.id_commentaire, c.id_client, c.note, c.contenu_filtre, c.est_filtre, c.date_creation,
      (SELECT COUNT(*) FROM CommentaireLikes cl WHERE cl.id_commentaire = c.id_commentaire) AS nb_likes
    FROM Commentaires c
    WHERE c.id_art = :id
    ORDER BY c.date_creation DESC
  ");
  $stmt->execute([':id' => $id_art]);
  $commentaires = [];
  while ($row = $stmt->fetch()) { $commentaires[] = $row; }

  // questions
  $searchQ = trim($_GET['qsearch'] ?? '');
  if ($searchQ !== '') {
    $stmt = $bdd->prepare("
      SELECT q.id_question, q.id_client, q.contenu_filtre, q.est_filtre, q.date_creation
      FROM Questions q
      WHERE q.id_art = :id AND q.contenu_filtre LIKE :s
      ORDER BY q.date_creation DESC
    ");
    $stmt->execute([':id' => $id_art, ':s' => '%' . $searchQ . '%']);
  } else {
    $stmt = $bdd->prepare("
      SELECT q.id_question, q.id_client, q.contenu_filtre, q.est_filtre, q.date_creation
      FROM Questions q
      WHERE q.id_art = :id
      ORDER BY q.date_creation DESC
    ");
    $stmt->execute([':id' => $id_art]);
  }
  $questions = [];
  while ($row = $stmt->fetch()) { $questions[] = $row; }

  // réponses (toutes) pour construire arbre
  $stmt = $bdd->prepare("
    SELECT id_reponse, id_question, id_client, id_parent, contenu_filtre, est_filtre, date_creation
    FROM Reponses
    WHERE id_question IN (SELECT id_question FROM Questions WHERE id_art = :id)
    ORDER BY date_creation ASC
  ");
  $stmt->execute([':id' => $id_art]);
  $reps = [];
  while ($r = $stmt->fetch()) { $reps[] = $r; }

  // index réponses par question + parent
  $repByQ = [];
  foreach ($reps as $r) {
    $qid = (int)$r['id_question'];
    $pid = $r['id_parent'] === null ? 0 : (int)$r['id_parent'];
    if (!isset($repByQ[$qid])) $repByQ[$qid] = [];
    if (!isset($repByQ[$qid][$pid])) $repByQ[$qid][$pid] = [];
    $repByQ[$qid][$pid][] = $r;
  }

  function renderAnswers(int $qid, int $parentId, array $repByQ, int $depth, int $id_art) {
    if (!isset($repByQ[$qid][$parentId])) return;

    foreach ($repByQ[$qid][$parentId] as $ans) {
      $pad = 16 * $depth;
      $txt = $ans['contenu_filtre'] ?? '';
      $txt = nl2br(strip_tags($txt));
      $date = date('d/m/Y H:i', strtotime($ans['date_creation']));
      $owner = (isset($_SESSION['client']) && (int)$_SESSION['client']['id_client'] === (int)$ans['id_client']);

      echo '<div style="margin-left:' . $pad . 'px; padding:10px; background:#f8f9fa; border-radius:10px; border-left:4px solid #86a386; margin-top:10px;">';
      echo '<div style="font-size:0.9rem;color:#556b55;">Réponse • ' . $date . ($ans['est_filtre'] ? ' • (filtré)' : '') . '</div>';
      echo '<div>' . $txt . '</div>';

      if (isset($_SESSION['client'])) {
        echo '<form action="../answer_add.php" method="post" style="margin-top:8px;">';
        echo '<input type="hidden" name="id_art" value="' . (int)$id_art . '">';
        echo '<input type="hidden" name="id_question" value="' . (int)$qid . '">';
        echo '<input type="hidden" name="id_parent" value="' . (int)$ans['id_reponse'] . '">';
        echo '<textarea name="contenu" class="form-control" rows="2" placeholder="Répondre..." required></textarea>';
        echo '<button class="btn btn-outline" type="submit" style="margin-top:8px;">Répondre</button>';
        echo '</form>';
      }

      if ($owner) {
        echo '<form action="../answer_delete.php" method="post" style="margin-top:8px;">';
        echo '<input type="hidden" name="id_art" value="' . (int)$id_art . '">';
        echo '<input type="hidden" name="id_reponse" value="' . (int)$ans['id_reponse'] . '">';
        echo '<button class="btn btn-outline" type="submit">Supprimer</button>';
        echo '</form>';
      }

      echo '</div>';

      renderAnswers($qid, (int)$ans['id_reponse'], $repByQ, $depth + 1, $id_art);
    }
  }

} catch (Exception $e) {
  $dbError = $e->getMessage();
  $article = null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= $article ? strip_tags($article['nom']) . ' - Matcha Blossom' : 'Article - Matcha Blossom' ?></title>
  <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
<main class="container">
  <div class="article-container">

    <?php if (!empty($dbError ?? '')): ?>
      <div class="error-message"><?= strip_tags($dbError) ?></div>
    <?php endif; ?>

    <?php if (!$article): ?>
      <h1>Article introuvable</h1>
      <p><a href="../index.php">← Retour</a></p>
    <?php else: ?>
      <div class="article-image">
        <?php if (!empty($article['url_photo'])): ?>
          <img src="../<?= $article['url_photo'] ?>" alt="<?= strip_tags($article['nom']) ?>">
        <?php endif; ?>
      </div>

      <div class="article-details">
        <h1><?= strip_tags($article['nom']) ?></h1>
        <p class="article-price"><?= number_format((float)$article['prix'], 2, ',', ' ') ?> €</p>

        <p class="stock-info">
          <strong>Quantité en stock :</strong>
          <?= (int)$article['quantite'] > 0 ? '<span style="color:green;">' . (int)$article['quantite'] . ' dispo</span>' : '<span style="color:red;">Rupture</span>' ?>
        </p>

        <!-- BOUTON AJOUTER AU PANIER -->
        <?php if ((int)$article['quantite'] > 0): ?>
          <?php if (!isset($_SESSION['client'])): ?>
            <a href="../connexion.php" class="btn" style="margin-bottom:16px;">
              🔒 Se connecter pour acheter
            </a>
          <?php else: ?>
            <?php if (isset($_GET['added'])): ?>
              <div class="success-message">✅ Produit ajouté au panier !</div>
            <?php endif; ?>
            <form action="../ajouter.php" method="post" style="margin-bottom:16px;">
              <input type="hidden" name="id_article" value="<?= (int)$article['id_art'] ?>">
              <input type="hidden" name="redirect" value="articles/article.php?id_art=<?= (int)$id_art ?>">
              <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <label style="font-weight:600;color:var(--green-strong);">Quantité :</label>
                <input type="number" name="quantite" value="1" min="1"
                  max="<?= (int)$article['quantite'] ?>"
                  class="form-control" style="width:80px;">
                <button type="submit" class="btn">🛒 Ajouter au panier</button>
              </div>
            </form>
          <?php endif; ?>
        <?php else: ?>
          <div class="error-message" style="margin-bottom:16px;">⚠️ Produit en rupture de stock</div>
        <?php endif; ?>

        <h2>Description</h2>
        <p><?= nl2br(strip_tags((string)$article['description'])) ?></p>

        <hr style="margin:26px 0; opacity:.2;">

        <!-- NOTES + RÉPARTITION -->
        <h2 id="comments">⭐ Notes & Commentaires</h2>
        <p style="color:#556b55;font-weight:700;">
          <?php if ($avg_note === null): ?>
            Pas encore de note.
          <?php else: ?>
            Moyenne : <?= number_format($avg_note, 1, ',', ' ') ?>/5 sur <?= $nb_note ?> avis
          <?php endif; ?>
        </p>

        <?php if ($nb_note > 0): ?>
          <div style="background:#f8f9fa;border-radius:12px;padding:12px;margin:12px 0;border-left:4px solid #86a386;">
            <div><?= starsText(5) ?> : <?= (int)$stats['n5'] ?></div>
            <div><?= starsText(4) ?> : <?= (int)$stats['n4'] ?></div>
            <div><?= starsText(3) ?> : <?= (int)$stats['n3'] ?></div>
            <div><?= starsText(2) ?> : <?= (int)$stats['n2'] ?></div>
            <div><?= starsText(1) ?> : <?= (int)$stats['n1'] ?></div>
          </div>
        <?php endif; ?>

        <!-- FORM AJOUT COMMENTAIRE -->
        <?php if (!isset($_SESSION['client'])): ?>
          <div class="login-prompt">
            <h3>🔒 Connectez-vous pour commenter</h3>
            <a href="../connexion.php" class="btn btn-outline">Se connecter</a>
          </div>
        <?php else: ?>
          <?php if (!$peutCommenter): ?>
            <div class="login-prompt">
              <h3>🧾 Commentaire réservé aux acheteurs</h3>
              <p>Vous devez avoir acheté ce produit pour laisser un commentaire.</p>
            </div>
          <?php else: ?>
            <form action="../comment_add.php" method="post" style="margin-top:14px;">
              <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
              <div class="form-group">
                <label>Note :</label>
                <select name="note" class="form-control" required>
                  <option value="5">5 ⭐</option>
                  <option value="4">4 ⭐</option>
                  <option value="3">3 ⭐</option>
                  <option value="2">2 ⭐</option>
                  <option value="1">1 ⭐</option>
                </select>
              </div>
              <div class="form-group">
                <label>Votre commentaire :</label>
                <textarea name="contenu" class="form-control" rows="3" required></textarea>
              </div>
              <button class="btn-submit" type="submit">Poster</button>
            </form>
          <?php endif; ?>
        <?php endif; ?>

        <!-- LISTE COMMENTAIRES -->
        <?php if (empty($commentaires)): ?>
          <p style="margin-top:14px;">Aucun commentaire pour l’instant.</p>
        <?php else: ?>
          <?php foreach ($commentaires as $c):
            $txt = nl2br(strip_tags((string)$c['contenu_filtre']));
            $date = date('d/m/Y H:i', strtotime($c['date_creation']));
            $owner = (isset($_SESSION['client']) && (int)$_SESSION['client']['id_client'] === (int)$c['id_client']);
          ?>
            <div style="margin-top:14px;padding:12px;background:#fff;border-radius:14px;box-shadow:0 6px 14px rgba(34,51,34,0.06);">
              <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                <div style="font-weight:800;color:#223322;"><?= starsText((int)$c['note']) ?></div>
                <div style="color:#556b55;font-size:.9rem;">
                  <?= $date ?><?= $c['est_filtre'] ? ' • (filtré)' : '' ?>
                </div>
              </div>
              <div style="margin-top:10px;"><?= $txt ?></div>

              <div style="display:flex;gap:10px;align-items:center;margin-top:10px;flex-wrap:wrap;">
                <?php if (isset($_SESSION['client'])): ?>
                  <form action="../comment_like.php" method="post" style="display:inline;">
                    <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
                    <input type="hidden" name="id_commentaire" value="<?= (int)$c['id_commentaire'] ?>">
                    <button class="btn btn-outline" type="submit">👍 Like (<?= (int)$c['nb_likes'] ?>)</button>
                  </form>
                <?php else: ?>
                  <span style="color:#556b55;">👍 Likes : <?= (int)$c['nb_likes'] ?></span>
                <?php endif; ?>

                <?php if ($owner): ?>
                  <form action="../comment_delete.php" method="post" style="display:inline;">
                    <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
                    <input type="hidden" name="id_commentaire" value="<?= (int)$c['id_commentaire'] ?>">
                    <button class="btn btn-outline" type="submit">Supprimer</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <hr style="margin:26px 0; opacity:.2;">

        <!-- QUESTIONS -->
        <h2 id="questions">❓ Questions & Réponses</h2>

        <?php if (!isset($_SESSION['client'])): ?>
          <div class="login-prompt">
            <h3>🔒 Connectez-vous pour poser / répondre</h3>
            <a href="../connexion.php" class="btn btn-outline">Se connecter</a>
          </div>
        <?php else: ?>
          <form action="../question_add.php" method="post">
            <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
            <div class="form-group">
              <label>Poser une question :</label>
              <textarea name="contenu" class="form-control" rows="3" required></textarea>
            </div>
            <button class="btn-submit" type="submit">Poster la question</button>
          </form>
        <?php endif; ?>

        <!-- Recherche question déjà posée -->
        <form method="get" action="article.php" style="margin-top:14px;">
          <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
          <div class="form-group">
            <label>Rechercher une question :</label>
            <input type="text" name="qsearch" class="form-control" value="<?= strip_tags($searchQ) ?>" placeholder="mots-clés...">
          </div>
          <button class="btn btn-outline" type="submit">Rechercher</button>
          <?php if ($searchQ !== ''): ?>
            <a class="btn btn-outline" href="article.php?id_art=<?= (int)$id_art ?>">Reset</a>
          <?php endif; ?>
        </form>

        <?php if (empty($questions)): ?>
          <p style="margin-top:14px;">Aucune question pour l’instant.</p>
        <?php else: ?>
          <?php foreach ($questions as $q):
            $qid = (int)$q['id_question'];
            $qtxt = nl2br(strip_tags((string)$q['contenu_filtre']));
            $qdate = date('d/m/Y H:i', strtotime($q['date_creation']));
            $ownerQ = (isset($_SESSION['client']) && (int)$_SESSION['client']['id_client'] === (int)$q['id_client']);
          ?>
            <div style="margin-top:16px;padding:14px;background:#fff;border-radius:14px;box-shadow:0 6px 14px rgba(34,51,34,0.06);">
              <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                <div style="font-weight:800;color:#223322;">Question</div>
                <div style="color:#556b55;font-size:.9rem;"><?= $qdate ?><?= $q['est_filtre'] ? ' • (filtré)' : '' ?></div>
              </div>
              <div style="margin-top:10px;"><?= $qtxt ?></div>

              <?php if ($ownerQ): ?>
                <form action="../question_delete.php" method="post" style="margin-top:10px;">
                  <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
                  <input type="hidden" name="id_question" value="<?= $qid ?>">
                  <button class="btn btn-outline" type="submit">Supprimer la question</button>
                </form>
              <?php endif; ?>

              <?php if (isset($_SESSION['client'])): ?>
                <form action="../answer_add.php" method="post" style="margin-top:12px;">
                  <input type="hidden" name="id_art" value="<?= (int)$id_art ?>">
                  <input type="hidden" name="id_question" value="<?= $qid ?>">
                  <input type="hidden" name="id_parent" value="0">
                  <textarea name="contenu" class="form-control" rows="2" placeholder="Répondre à cette question..." required></textarea>
                  <button class="btn btn-outline" type="submit" style="margin-top:8px;">Répondre</button>
                </form>
              <?php endif; ?>

              <?php
                // réponses imbriquées
                renderAnswers($qid, 0, $repByQ, 1, $id_art);
              ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <p style="margin-top:30px;">
          <a href="../index.php">← Retour à l'accueil</a>
        </p>
      </div>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
