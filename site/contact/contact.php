<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Contact - Matcha Blossom</title>
  <link rel="stylesheet" href="../styles/style.css">
</head>
<body>

<header class="hero">
  <div class="hero-inner container">
    <h1>🌸 Matcha Blossom 🍵</h1>
    <p class="subtitle">Page de contact</p>

    <div class="hero-cta" style="margin-top: 15px;">
      <a href="../index.php" class="btn btn-outline">Accueil</a>

      <?php if (!isset($_SESSION['client'])): ?>
        <a href="../connexion.php" class="btn btn-outline">Se connecter</a>
        <a href="../nouveau.php" class="btn btn-outline">Nouveau client</a>
      <?php else: ?>
        <span class="welcome-message">
          Bonjour <?= $_SESSION['client']['prenom'] ?> <?= $_SESSION['client']['nom'] ?>
        </span>
        <a href="../deconnexion.php" class="btn btn-outline">Se déconnecter</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container">
  <div class="form-container" style="max-width: 750px;">
    <h2>À propos du projet</h2>

    <p>
      Ce site a été réalisé dans le cadre du module <strong>Programmation Web</strong>
      en <strong>L3 MIASHS</strong> à l’Université Paul Valéry – Montpellier.
    </p>

    <h3>Informations personnelles</h3>
    <p><strong>Nom :</strong> Ribault Chloé</p>
    <p><strong>Parcours académique :</strong> Étudiante en MIASHS</p>
    <p><strong>Parcours scolaire :</strong> Baccalauréat Mathématiques, Physique-Chimie, SES</p>
    <p><strong>Passe-temps :</strong> Piano 🎹, Sport 🧘🏽‍♀️, Matcha 🍵</p>
    <p><strong>Email :</strong> chloeribault@icloud.com</p>

    <div style="margin: 20px 0; text-align:center;">
      <img src="../images/photo-toi.jpg"
           alt="Photo de Chloé Ribault"
           style="max-width:200px; border-radius:12px; box-shadow:0 6px 14px rgba(0,0,0,0.1);">
    </div>

    <p style="text-align:center; margin-top:20px;">
      <a href="../index.php">← Retour à l'accueil</a>
    </p>
  </div>
</main>

</body>
</html>
