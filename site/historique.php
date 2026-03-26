<?php
session_start();
if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}
require_once __DIR__ . '/bd.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Historique - Matcha Blossom</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
  <div class="hero-inner container">
    <h1>🌸 Matcha Blossom 🍵</h1>
    <p class="subtitle">Historique des commandes (TP6)</p>
  </div>
</header>

<main class="container">
  <div class="history-container">
    <h2>Vos commandes</h2>

    <?php
    try {
        $bdd = getBD();
        $stmt = $bdd->prepare("
            SELECT c.id_commande, c.id_art, a.nom AS article_nom, a.prix, c.quantite, c.envoi, c.date_commande
            FROM Commandes c
            JOIN Articles a ON c.id_art = a.id_art
            WHERE c.id_client = :id_client
            ORDER BY c.date_commande DESC
        ");
        $stmt->execute([':id_client' => (int)$_SESSION['client']['id_client']]);

        $aDesCommandes = false;
    ?>

    <table class="history-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Article</th>
          <th>Prix</th>
          <th>Quantité</th>
          <th>Total</th>
          <th>Date</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($c = $stmt->fetch()): ?>
        <?php
          $aDesCommandes = true;
          $total = (float)$c['prix'] * (int)$c['quantite'];
          $statut = ((int)$c['envoi'] === 1) ? "Expédié ✅" : "En préparation ⏳";
          $class = ((int)$c['envoi'] === 1) ? "status-shipped" : "status-pending";
        ?>
        <tr>
          <td><?= (int)$c['id_commande'] ?></td>
          <td><?= strip_tags($c['article_nom']) ?></td>
          <td><?= number_format((float)$c['prix'], 2, ',', ' ') ?> €</td>
          <td><?= (int)$c['quantite'] ?></td>
          <td><?= number_format($total, 2, ',', ' ') ?> €</td>
          <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
          <td class="<?= $class ?>"><?= $statut ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <?php if (!$aDesCommandes): ?>
      <div class="empty-history">
        <h3>📭 Aucune commande pour le moment</h3>
        <a href="index.php" class="btn">Découvrir nos produits</a>
      </div>
    <?php endif; ?>

    <?php } catch (Exception $e) { ?>
      <div class="error-message">Erreur historique : <?= strip_tags($e->getMessage()) ?></div>
    <?php } ?>

    <div class="history-actions">
      <a href="index.php" class="btn btn-outline">← Retour à l'accueil</a>
      <a href="panier.php" class="btn">Voir mon panier</a>
    </div>
  </div>
</main>

</body>
</html>
