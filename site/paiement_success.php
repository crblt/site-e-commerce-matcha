<?php
session_start();
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/stripe.php';

if (!isset($_GET['session_id'])) {
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['client']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit;
}

$session_id = $_GET['session_id'];

$message = "Erreur lors de la vérification du paiement.";

try {
    $checkout = $stripe->checkout->sessions->retrieve($session_id);

    if ($checkout->payment_status !== 'paid') {
        $message = "Paiement non confirmé (status: " . $checkout->payment_status . ").";
    } else {
        $bdd = getBD();
        $bdd->beginTransaction();

        $stmtCheck = $bdd->prepare("SELECT quantite FROM Articles WHERE id_art = :id LIMIT 1");
        $stmtCommande = $bdd->prepare("INSERT INTO Commandes (id_art, id_client, quantite) VALUES (:id_art, :id_client, :quantite)");
        $stmtStock = $bdd->prepare("UPDATE Articles SET quantite = quantite - :qte WHERE id_art = :id AND quantite >= :qte");

        foreach ($_SESSION['panier'] as $item) {
            $idArt = (int)$item['id_article'];
            $qte = (int)$item['quantite'];

            $stmtCheck->execute([':id' => $idArt]);
            $art = $stmtCheck->fetch();

            if (!$art || (int)$art['quantite'] < $qte) {
                throw new Exception("Stock insuffisant pour l'article id=" . $idArt);
            }

            $stmtCommande->execute([
                ':id_art' => $idArt,
                ':id_client' => (int)$_SESSION['client']['id_client'],
                ':quantite' => $qte
            ]);

            $stmtStock->execute([
                ':qte' => $qte,
                ':id' => $idArt
            ]);
        }

        $bdd->commit();

        unset($_SESSION['panier']);
        $message = "Paiement réussi ! Votre commande a été traitée.";
    }

} catch (Exception $e) {
    if (isset($bdd) && $bdd instanceof PDO && $bdd->inTransaction()) {
        $bdd->rollBack();
    }
    $message = "Erreur paiement : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Réussi - Matcha Blossom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
    <div class="hero-inner container">
        <h1>🌸 Matcha Blossom 🍵</h1>
        <p class="subtitle">Paiement confirmé</p>
    </div>
</header>

<main class="container">
    <div class="confirmation-container">
        <div class="success-icon">✅</div>
        <div class="confirmation-message">
            <h2>Paiement</h2>
            <p><?= strip_tags($message) ?></p>
        </div>
        <div class="confirmation-actions">
            <a href="index.php" class="btn">Retour à l'accueil</a>
            <a href="historique.php" class="btn btn-outline">Voir mon historique</a>
        </div>
    </div>
</main>

</body>
</html>
