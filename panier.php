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
  <title>Panier - Matcha Blossom</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
  <div class="hero-inner container">
    <h1>🌸 Matcha Blossom 🍵</h1>
    <p class="subtitle">Votre panier (TP5)</p>
  </div>
</header>

<main class="container">
  <div class="cart-container">
    <h2>Votre panier</h2>

    <?php if (empty($_SESSION['panier'])): ?>
      <div class="empty-cart">
        <h3>🛒 Votre panier est vide.</h3>
        <a href="index.php" class="btn">Découvrir nos produits</a>
      </div>
    <?php else: ?>
      <?php
      try {
          $bdd = getBD();
          $totalCommande = 0;
      ?>
      <table class="cart-table">
        <thead>
          <tr>
            <th>Article</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Prix total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['panier'] as $item): ?>
          <?php
          $stmt = $bdd->prepare("SELECT nom, prix FROM Articles WHERE id_art = :id LIMIT 1");
          $stmt->execute([':id' => (int)$item['id_article']]);
          $article = $stmt->fetch();

          if ($article) {
              $prixUnitaire = (float)$article['prix'];
              $prixTotal = $prixUnitaire * (int)$item['quantite'];
              $totalCommande += $prixTotal;
          ?>
          <tr>
            <td><?= strip_tags($article['nom']) ?></td>
            <td><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
            <td><?= (int)$item['quantite'] ?></td>
            <td><?= number_format($prixTotal, 2, ',', ' ') ?> €</td>
          </tr>
          <?php } ?>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="total-row">
            <td colspan="3"><strong>Total :</strong></td>
            <td><strong><?= number_format($totalCommande, 2, ',', ' ') ?> €</strong></td>
          </tr>
        </tfoot>
      </table>

      <div class="cart-actions">
        <a href="index.php" class="btn btn-outline">← Continuer mes achats</a>
        <a href="commande.php" class="btn">Passer la commande</a>
      </div>

      <?php } catch (Exception $e) { ?>
        <div class="error-message">Erreur panier : <?= strip_tags($e->getMessage()) ?></div>
      <?php } ?>
    <?php endif; ?>
  </div>
</main>

</body>
</html>
