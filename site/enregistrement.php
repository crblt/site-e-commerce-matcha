<?php
session_start();
require_once __DIR__ . '/bd.php';

// Stripe optionnel (ne bloque plus l'inscription si la clé est invalide)
$stripeAvailable = false;
$stripe_customer_id = null;
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    require_once __DIR__ . '/stripe.php';
    $stripeAvailable = true;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: nouveau.php');
    exit;
}

$nom       = trim($_GET['n']    ?? '');
$prenom    = trim($_GET['p']    ?? '');
$adresse   = trim($_GET['adr'] ?? '');
$telephone = trim($_GET['num'] ?? '');
$email     = trim($_GET['mail'] ?? '');
$mdp1      = $_GET['mdp1'] ?? '';
$mdp2      = $_GET['mdp2'] ?? '';

// Validation
if ($nom === '' || $prenom === '' || $adresse === '' || $telephone === ''
    || $email === '' || $mdp1 === '' || $mdp2 === '' || $mdp1 !== $mdp2) {
    $params = http_build_query(['n'=>$nom,'p'=>$prenom,'adr'=>$adresse,'num'=>$telephone,'mail'=>$email]);
    header('Location: nouveau.php?' . $params . '&error=1');
    exit;
}

try {
    $bdd = getBD();

    // Email unique
    $stmt = $bdd->prepare("SELECT id_client FROM Clients WHERE mail = :mail LIMIT 1");
    $stmt->execute([':mail' => $email]);
    if ($stmt->fetch()) {
        header('Location: nouveau.php?error=email_exists');
        exit;
    }

    // Stripe (optionnel)
    if ($stripeAvailable) {
        $res = createStripeCustomer($email, $prenom . ' ' . $nom);
        if (is_array($res) && !empty($res['ok']) && $res['ok'] === true) {
            $stripe_customer_id = $res['id'];
        }
        // Si Stripe échoue, on continue sans id_stripe
    }

    $mdp_hache = password_hash($mdp1, PASSWORD_DEFAULT);

    $stmt = $bdd->prepare("
        INSERT INTO Clients (nom, prenom, adresse, numero, mail, mdp, id_stripe)
        VALUES (:nom, :prenom, :adresse, :numero, :mail, :mdp, :id_stripe)
    ");
    $stmt->execute([
        ':nom'       => $nom,
        ':prenom'    => $prenom,
        ':adresse'   => $adresse,
        ':numero'    => $telephone,
        ':mail'      => $email,
        ':mdp'       => $mdp_hache,
        ':id_stripe' => $stripe_customer_id
    ]);

    $id_client = $bdd->lastInsertId();

    $_SESSION['client'] = [
        'id_client' => $id_client,
        'nom'       => $nom,
        'prenom'    => $prenom,
        'mail'      => $email,
        'adresse'   => $adresse,
        'numero'    => $telephone,
        'id_stripe' => $stripe_customer_id
    ];

    header('Location: index.php?inscription=success');
    exit;

} catch (Exception $e) {
    header('Location: nouveau.php?error=db');
    exit;
}
