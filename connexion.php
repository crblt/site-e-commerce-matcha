<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Matcha Blossom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .success-message, .error-message {
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
            display: none;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

    <header class="hero">
        <div class="hero-inner container">
            <h1>🌸 Matcha Blossom 🍵</h1>
            <p class="subtitle">Connectez-vous à votre compte</p>
        </div>
    </header>

    <main class="container">
        <div class="form-container">
            <h2>Connexion</h2>
            
            <div id="message"></div>
            
            <form id="connexionForm">
                <div class="form-group">
                    <label for="mail">Adresse e-mail :</label>
                    <input type="email" id="mail" name="mail" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="mdp">Mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" class="form-control" required>
                </div>
                
                <button type="submit" class="btn-submit">Se connecter</button>
            </form>
            
            <div class="signup-link">
                <p>Pas encore de compte ?</p>
                <a href="nouveau.php" class="btn btn-outline">Créer un compte</a>
            </div>
            
            <a href="index.php" class="back-link">← Retour à l'accueil</a>
        </div>
    </main>

    <script>
    $(document).ready(function() {
        $('#connexionForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            
            $.ajax({
                url: 'ajax_login.php',
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#message')
                            .removeClass('error-message')
                            .addClass('success-message')
                            .text(response.message)
                            .show();
                        
                        // Redirection après 1 seconde
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 1000);
                    } else {
                        $('#message')
                            .removeClass('success-message')
                            .addClass('error-message')
                            .text(response.message)
                            .show();
                    }
                },
                error: function() {
                    $('#message')
                        .removeClass('success-message')
                        .addClass('error-message')
                        .text('Erreur lors de la connexion. Veuillez réessayer.')
                        .show();
                }
            });
        });
    });
    </script>

</body>
</html>