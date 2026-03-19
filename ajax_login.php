<?php
session_start();
require_once __DIR__ . '/bd.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$mail = $_POST['mail'] ?? '';
$mdp  = $_POST['mdp'] ?? '';

if (empty($mail) || empty($mdp)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires.']);
    exit;
}

try {
    $bdd = getBD();
    $stmt = $bdd->prepare("SELECT * FROM Clients WHERE mail = :mail LIMIT 1");
    $stmt->execute([':mail' => $mail]);
    $client = $stmt->fetch();

    if (!$client) {
        echo json_encode(['success' => false, 'message' => 'Adresse email ou mot de passe incorrect.']);
        exit;
    }

    $ok = false;

    if (password_verify($mdp, $client['mdp'])) {
        $ok = true;
    } elseif ($client['mdp'] === $mdp) {
        $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
        $stmt2 = $bdd->prepare("UPDATE Clients SET mdp = :mdp WHERE id_client = :id");
        $stmt2->execute([':mdp' => $mdp_hache, ':id' => $client['id_client']]);
        $ok = true;
    }

    if (!$ok) {
        echo json_encode(['success' => false, 'message' => 'Adresse email ou mot de passe incorrect.']);
        exit;
    }

    $_SESSION['client'] = [
        'id_client' => $client['id_client'],
        'nom' => $client['nom'],
        'prenom' => $client['prenom'],
        'mail' => $client['mail'],
        'adresse' => $client['adresse'],
        'numero' => $client['numero'],
        'id_stripe' => $client['id_stripe'] ?? null
    ];

    echo json_encode(['success' => true, 'message' => 'Connexion réussie ! Redirection...']);
    exit;

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur technique.']);
    exit;
}
