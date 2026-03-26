<?php
session_start();
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/stripe.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo 'Invalid request';
    exit;
}

if (!isset($_SESSION['client']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['client']['id_stripe'])) {
    header('Location: commande.php?error=stripe_user');
    exit;
}

try {
    $bdd = getBD();

    $TOTO = [];

    foreach ($_SESSION['panier'] as $item) {
        $idArt = (int)$item['id_article'];
        $qte   = (int)$item['quantite'];

        $stmt = $bdd->prepare("SELECT id_stripe FROM Articles WHERE id_art = :id LIMIT 1");
        $stmt->execute([':id' => $idArt]);
        $art = $stmt->fetch();

        if ($art && !empty($art['id_stripe'])) {
            $TOTO[] = [
                'price' => $art['id_stripe'],
                'quantity' => $qte
            ];
        }
    }

    if (empty($TOTO)) {
        header('Location: commande.php?error=stripe_products');
        exit;
    }

    $checkout_session = $stripe->checkout->sessions->create([
        'customer' => $_SESSION['client']['id_stripe'],
        'success_url' => 'http://localhost:8888/Ribault/paiement_success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => 'http://localhost:8888/Ribault/paiement_cancel.php',
        'mode' => 'payment',
        'automatic_tax' => ['enabled' => false],
        'line_items' => $TOTO,
    ]);

    header("HTTP/1.1 303 See Other");
    header("Location: " . $checkout_session->url);
    exit;

} catch (Exception $e) {
    header('Location: commande.php?error=stripe');
    exit;
}
