<?php
session_start();

if (!isset($_SESSION['client'])) {
    // Sauvegarder l'URL de retour pour rediriger après connexion
    header('Location: connexion.php');
    exit;
}

if (!isset($_POST['id_article'], $_POST['quantite'])) {
    header('Location: index.php');
    exit;
}

$id_article = intval($_POST['id_article']);
$quantite   = intval($_POST['quantite']);
$redirect   = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';

if ($id_article <= 0 || $quantite <= 0) {
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$articleExiste = false;
foreach ($_SESSION['panier'] as &$item) {
    if ($item['id_article'] == $id_article) {
        $item['quantite'] += $quantite;
        $articleExiste = true;
        break;
    }
}
unset($item);

if (!$articleExiste) {
    $_SESSION['panier'][] = [
        'id_article' => $id_article,
        'quantite'   => $quantite
    ];
}

// Rediriger vers la page d'origine avec un message de confirmation
$sep = (strpos($redirect, '?') !== false) ? '&' : '?';
header('Location: ' . $redirect . $sep . 'added=1');
exit;
?>
