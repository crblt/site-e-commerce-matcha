<?php
session_start();

if (!isset($_SESSION['client']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/bd.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande - Matcha Blossom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
    <div class="hero-inner container">
        <h1>🌸 Matcha Blossom 🍵</h1>
        <p class="subtitle">Récapitulatif de votre commande</p>
    </div>
</header>

<main class="container">
    <div class="order-container">
        <h2>Récapitulatif de votre commande</h2>

        <?php
        $totalCommande = 0;

        try {
            $bdd = getBD();
        ?>
        <table class="order-table">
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
                    <td><?= $article['nom'] ?></td>
                    <td><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
                    <td><?= (int)$item['quantite'] ?></td>
                    <td><?= number_format($prixTotal, 2, ',', ' ') ?> €</td>
                </tr>
                <?php } ?>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="order-total">
            <h3>Montant de votre commande : <?= number_format($totalCommande, 2, ',', ' ') ?> €</h3>
        </div>

        <div class="shipping-address">
            <h3>La commande sera expédiée à l'adresse suivante :</h3>
            <div class="address-details">
                <p><strong><?= $_SESSION['client']['prenom'] ?> <?= $_SESSION['client']['nom'] ?></strong></p>
                <p><?= $_SESSION['client']['adresse'] ?></p>
            </div>
        </div>

        <?php } catch (Exception $e) { ?>
            <div class="error-message">
                Erreur lors du chargement de la commande : <?= $e->getMessage() ?>
            </div>
        <?php } ?>

        <div class="order-actions">

            <form action="paiement.php" method="post" style="display:inline;">
                <button type="submit" class="btn" style="background:#635bff;">
                    🎫 Payer avec Stripe
                </button>
            </form>

            <form action="acheter.php" method="post" style="display:inline;">
                <button type="submit" class="btn btn-outline">Valider sans paiement</button>
            </form>

            <a href="index.php" class="btn btn-outline">← Retour à l'accueil</a>
        </div>
    </div>
</main>

</body>
</html>
