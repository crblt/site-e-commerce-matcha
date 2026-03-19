<?php
session_start();

$nom = $_GET['n'] ?? '';
$prenom = $_GET['p'] ?? '';
$adresse = $_GET['adr'] ?? '';
$telephone = $_GET['num'] ?? '';
$email = $_GET['mail'] ?? '';

$error = $_GET['error'] ?? '';
$msg = '';

if ($error === '1') {
    $msg = "Tous les champs sont obligatoires et les mots de passe doivent être identiques.";
} elseif ($error === 'email_exists') {
    $msg = "Cette adresse email est déjà utilisée.";
} elseif ($error === 'db') {
    $msg = "Erreur base de données. Veuillez réessayer.";
} elseif ($error === 'stripe') {
    $msg = "Erreur Stripe : impossible de créer le client Stripe. Vérifiez vos clés Stripe.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Client - Matcha Blossom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

<header class="hero">
    <div class="hero-inner container">
        <h1>🌸 Matcha Blossom 🍵</h1>
        <p class="subtitle">Créer un compte (TP4)</p>
    </div>
</header>

<main class="container">
    <div class="form-container">
        <h2>Nouveau client</h2>

        <?php if ($msg !== ''): ?>
            <div class="error-message"><?= strip_tags($msg) ?></div>
        <?php endif; ?>

        <form action="enregistrement.php" method="get">
            <div class="form-group">
                <label for="n">Nom :</label>
                <input type="text" id="n" name="n" class="form-control" value="<?= strip_tags($nom) ?>" required>
            </div>

            <div class="form-group">
                <label for="p">Prénom :</label>
                <input type="text" id="p" name="p" class="form-control" value="<?= strip_tags($prenom) ?>" required>
            </div>

            <div class="form-group">
                <label for="adr">Adresse :</label>
                <input type="text" id="adr" name="adr" class="form-control" value="<?= strip_tags($adresse) ?>" required>
            </div>

            <div class="form-group">
                <label for="num">Téléphone :</label>
                <input type="tel" id="num" name="num" class="form-control" value="<?= strip_tags($telephone) ?>" required>
            </div>

            <div class="form-group">
                <label for="mail">E-mail :</label>
                <input type="email" id="mail" name="mail" class="form-control" value="<?= strip_tags($email) ?>" required>
            </div>

            <div class="form-group">
                <label for="mdp1">Mot de passe :</label>
                <input type="password" id="mdp1" name="mdp1" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="mdp2">Confirmation :</label>
                <input type="password" id="mdp2" name="mdp2" class="form-control" required>
            </div>

            <button type="submit" class="btn-submit">Créer mon compte</button>
        </form>

        <div class="signup-link">
            <p>Déjà un compte ?</p>
            <a href="connexion.php" class="btn btn-outline">Se connecter</a>
        </div>

        <a href="index.php" class="back-link">← Retour à l'accueil</a>
    </div>
</main>

</body>
</html>
