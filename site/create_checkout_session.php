<?php
require_once 'vendor/autoload.php';
require_once 'stripe.php';
require_once 'bd.php';

session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

if (!isset($_SESSION['client'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Utilisateur non connecté']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $panier = $input['panier'] ?? [];
    
    if (empty($panier)) {
        http_response_code(400);
        echo json_encode(['error' => 'Panier vide']);
        exit;
    }
    
    $bdd = getBD();
    
    $stmt = $bdd->prepare("SELECT id_stripe FROM Clients WHERE id_client = :id_client");
    $stmt->execute([':id_client' => $_SESSION['client']['id_client']]);
    $client = $stmt->fetch();
    
    $customer_id = $client['id_stripe'];
    
    $line_items = [];
    foreach ($panier as $article) {
        if (!empty($article['id_stripe'])) {
            $line_items[] = [
                'price' => $article['id_stripe'],
                'quantity' => $article['quantite'],
            ];
        }
    }
    
    if (empty($line_items)) {
        http_response_code(400);
        echo json_encode(['error' => 'Aucun produit Stripe configuré']);
        exit;
    }
    
    $checkout_session = \Stripe\Checkout\Session::create([
        'customer' => $customer_id,
        'success_url' => 'http://localhost:8888/Ribault/paiement_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'http://localhost:8888/Ribault/paiement_cancel.php',
        'payment_method_types' => ['card'],
        'mode' => 'payment',
        'automatic_tax' => ['enabled' => false],
        'line_items' => $line_items,
        'metadata' => [
            'client_id' => $_SESSION['client']['id_client']
        ]
    ]);
    
    echo json_encode(['id' => $checkout_session->id]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>