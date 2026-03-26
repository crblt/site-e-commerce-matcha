<?php
session_start();
require_once __DIR__ . '/bd.php';

try {
    $bdd = getBD();

    // Meilleure note d'abord : AVG(note) sur Commentaires
    $sql = "
      SELECT 
        a.id_art, a.nom, a.quantite, a.prix, a.url_photo, a.description,
        AVG(c.note) AS avg_note,
        COUNT(c.id_commentaire) AS nb_com
      FROM Articles a
      LEFT JOIN Commentaires c ON c.id_art = a.id_art
      GROUP BY a.id_art
      ORDER BY 
        (avg_note IS NULL) ASC,
        avg_note DESC,
        a.id_art ASC
    ";

    $stmt = $bdd->query($sql);

    $articles = [];
    while ($row = $stmt->fetch()) {
        $articles[] = $row;
    }

} catch (Exception $e) {
    $articles = [];
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Matcha Blossom - Accueil</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
  <div class="hero-inner container">
    <div class="arc-wrap" aria-hidden="true">
      <svg class="arc-title" viewBox="0 0 800 200" xmlns="http://www.w3.org/2000/svg" role="img">
        <defs>
          <path id="arc" d="M100,150 A400,400 0 0,1 700,150"></path>
        </defs>
        <text class="title-text" text-anchor="middle">
          <textPath href="#arc" startOffset="50%" dominant-baseline="middle">🌸 Matcha Blossom 🍵</textPath>
        </text>
      </svg>
    </div>

    <p class="subtitle">Thés • Pâtisseries • Beauté • Lifestyle — ambiance Matcha & Mood</p>

    <div class="hero-cta">
      <a class="btn" href="#products">Voir nos produits</a>
      <a class="btn btn-outline" href="contact/contact.php">Contact</a>
      <a class="btn btn-outline" href="convertisseur.html">Convertisseur € / FRF</a>

      <?php if (!isset($_SESSION['client'])): ?>
        <a class="btn btn-outline" href="nouveau.php">Nouveau Client</a>
        <a class="btn btn-outline" href="connexion.php">Se connecter</a>
      <?php else: ?>
        <span class="welcome-message">
          Bonjour <?= strip_tags($_SESSION['client']['prenom']) ?> <?= strip_tags($_SESSION['client']['nom']) ?>
        </span>
        <a class="btn btn-outline" href="panier.php">🛒 Panier</a>
        <a class="btn btn-outline" href="historique.php">📋 Historique</a>
        <a class="btn btn-outline" href="deconnexion.php">Se déconnecter</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container">
  <?php if (isset($_GET['inscription']) && $_GET['inscription'] === 'success'): ?>
    <div class="success-message" style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin:20px 0;text-align:center;border:1px solid #c3e6cb;">
      ✅ Votre compte a été créé avec succès !
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['commande']) && $_GET['commande'] === 'success'): ?>
    <div class="success-message" style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin:20px 0;text-align:center;border:1px solid #c3e6cb;">
      ✅ Votre commande a été enregistrée avec succès !
    </div>
  <?php endif; ?>

  <h1>Bienvenue chez 🌸 Matcha Blossom 🍵</h1>
  <p class="intro">Magasin fictif spécialisé dans l'univers du matcha : thés, desserts, accessoires et bien-être.</p>

  <h2 id="products">Nos produits</h2>

  <?php if (!empty($dbError ?? '')): ?>
    <div class="db-error" style="color:#b00020;text-align:center;margin:12px 0;">
      Erreur base de données : <?= strip_tags($dbError) ?>
    </div>
  <?php endif; ?>

  <section class="products" aria-label="Liste des produits">
    <?php if (empty($articles)): ?>
      <p>Aucun produit disponible pour le moment.</p>
    <?php else: ?>
      <?php foreach ($articles as $art):
        $link = 'articles/article.php?id_art=' . urlencode($art['id_art']);
        $img = !empty($art['url_photo']) ? $art['url_photo'] : 'images/placeholder.png';
        $avg = $art['avg_note'] !== null ? number_format((float)$art['avg_note'], 1, ',', ' ') : null;
        $nb = (int)$art['nb_com'];
      ?>
        <article class="card">
          <div class="card-media">
            <a href="<?= $link ?>" class="card-img-link" title="<?= strip_tags($art['nom']) ?>">
              <img src="<?= $img ?>" alt="<?= strip_tags($art['nom']) ?>">
            </a>
          </div>

          <div class="card-body">
            <h3 class="card-title"><a href="<?= $link ?>"><?= strip_tags($art['nom']) ?></a></h3>
            <p class="card-price"><?= number_format((float)$art['prix'], 2, ',', ' ') ?> €</p>

            <p style="margin-top:8px;color:#556b55;font-weight:600;">
              <?php if ($avg === null): ?>
                ⭐ Pas encore de note
              <?php else: ?>
                ⭐ <?= $avg ?>/5 (<?= $nb ?> avis)
              <?php endif; ?>
            </p>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <section class="ambiance">
    <h2>🔍 Découvrez nos produits en un clic</h2>
    <label><input type="radio" name="photo" value="images/matcha-latte.png" onchange="afficherImage()"> Matcha Cérémonie</label>
    <label><input type="radio" name="photo" value="images/mochi-matcha.png" onchange="afficherImage()"> Mochi au Matcha</label>
    <label><input type="radio" name="photo" value="images/chasen.png" onchange="afficherImage()"> Fouet Chasen</label>
    <label><input type="radio" name="photo" value="images/chawan-bol.png" onchange="afficherImage()"> Bol Chawan</label>
    <label><input type="radio" name="photo" value="images/matcha-fraise.png" onchange="afficherImage()"> Matcha à la fraise</label>
    <label><input type="radio" name="photo" value="images/matcha-vanille.png" onchange="afficherImage()"> Matcha à la Vanille</label>
    <label><input type="radio" name="photo" value="images/tote-bag.png" onchange="afficherImage()"> Tote Bag</label>
    <label><input type="radio" name="photo" value="images/masque-matcha.png" onchange="afficherImage()"> Masque Visage</label>

    <div class="image-box">
      <img id="image" src="" alt="Aperçu du produit">
    </div>
  </section>

  <h2>Concepteurs du site</h2>
  <ul class="concepteurs"><li>Chloé Ribault</li></ul>

  <p class="footer-link">
    <a href="contact/contact.php">Contact</a> |
    <a href="convertisseur.html">Convertisseur € / FRF</a>
  </p>
</main>

<script>
function afficherImage() {
  const radios = document.getElementsByName('photo');
  const imageElement = document.getElementById('image');
  for (let radio of radios) {
    if (radio.checked) { imageElement.src = radio.value; break; }
  }
}
</script>
</body>
</html>
