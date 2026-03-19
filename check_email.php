<?php
require_once 'bd.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];
    
    try {
        $bdd = getBD();
        $stmt = $bdd->prepare("SELECT id_client FROM Clients WHERE mail = :mail");
        $stmt->execute([':mail' => $email]);
        $exists = $stmt->fetch() !== false;
        
        echo json_encode(['exists' => $exists]);
    } catch (Exception $e) {
        echo json_encode(['exists' => false]);
    }
} else {
    echo json_encode(['exists' => false]);
}
?>