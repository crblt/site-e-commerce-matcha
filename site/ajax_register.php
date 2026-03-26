<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/stripe.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$nom = trim($_POST['n'] ?? '');
$prenom = trim($_POST['p'] ?? '');
$adresse = trim($_POST['adr'] ?? '');
$telephone = trim($_POST['num'] ?? '');
$email = trim($_POST['mail'] ?? '');
$mdp1 = $_POST['mdp1'] ?? '';
$mdp2 = $_POST['mdp2'] ?? '';

if ($nom === '' || $prenom === '' || $adresse === '' || $telephone === '' || $email === '' || $mdp1 === '' || $mdp2 === '') {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires.']);
    exit;
}
if ($mdp1 !== $mdp2) {
    echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format d’email invalide.']);
    exit;
}

try {
    $bdd = getBD();

    // email unique
    $stmt = $bdd->prepare("SELECT id_client FROM Clients WHERE mail = :mail LIMIT 1");
    $stmt->execute([':mail' => $email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Cette adresse email est déjà utilisée.']);
        exit;
    }


    $res = createStripeCustomer($email, $prenom . ' ' . $nom);
    if (!$res['ok']) {

        echo json_encode(['success' => false, 'message' => "Erreur Stripe (création customer) : " . $res['error']]);
        exit;
    }
    $stripe_customer_id = $res['id'];

    // hash mdp
    $mdp_hache = password_hash($mdp1, PASSWORD_DEFAULT);


    $stmt = $bdd->prepare("
        INSERT INTO Clients (nom, prenom, adresse, numero, mail, mdp, id_stripe)
        VALUES (:nom, :prenom, :adresse, :numero, :mail, :mdp, :id_stripe)
    ");
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':adresse' => $adresse,
        ':numero' => $telephone,
        ':mail' => $email,
        ':mdp' => $mdp_hache,
        ':id_stripe' => $stripe_customer_id
    ]);

    $id_client = $bdd->lastInsertId();

    $_SESSION['client'] = [
        'id_client' => $id_client,
        'nom' => $nom,
        'prenom' => $prenom,
        'mail' => $email,
        'adresse' => $adresse,
        'numero' => $telephone,
        'id_stripe' => $stripe_customer_id
    ];

    echo json_encode(['success' => true, 'message' => 'Compte créé (Stripe OK) ! Redirection...']);
    exit;

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
    exit;
}
