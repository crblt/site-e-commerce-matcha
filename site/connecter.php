<?php
session_start();

function verifierIdentifiants($mail, $mdp) {
    try {
        require_once 'bd.php';
        $bdd = getBD();

        $stmt = $bdd->prepare("SELECT * FROM Clients WHERE mail = :mail");
        $stmt->execute([':mail' => $mail]);
        $client = $stmt->fetch();

        if (!$client) return false;

        if (password_verify($mdp, $client['mdp'])) {
            return $client;
        } elseif ($client['mdp'] === $mdp) {
            $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $bdd->prepare("UPDATE Clients SET mdp = :mdp WHERE id_client = :id");
            $stmt->execute([':mdp' => $mdp_hache, ':id' => $client['id_client']]);
            return $client;
        }

        return false;

    } catch (Exception $e) {
        error_log("Erreur vérification identifiants: " . $e->getMessage());
        return false;
    }
}

$mail = $_POST['mail'] ?? '';
$mdp = $_POST['mdp'] ?? '';

if (empty($mail) || empty($mdp)) {
    header('Location: connexion.php?error=empty');
    exit;
}

$client = verifierIdentifiants($mail, $mdp);

if ($client) {
    $_SESSION['client'] = [
        'id_client' => $client['id_client'],
        'nom' => $client['nom'],
        'prenom' => $client['prenom'],
        'mail' => $client['mail'],
        'adresse' => $client['adresse'],
        'numero' => $client['numero'],
        'id_stripe' => $client['id_stripe'] ?? null
    ];

    header('Location: index.php');
    exit;
} else {
    header('Location: connexion.php?error=invalid');
    exit;
}
?>
