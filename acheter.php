<?php
session_start();

if (!isset($_SESSION['client']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/bd.php';

try {
    $bdd = getBD();
    
    $bdd->beginTransaction();
    
    $stmtCommande = $bdd->prepare("INSERT INTO Commandes (id_art, id_client, quantite) VALUES (:id_art, :id_client, :quantite)");
    $stmtStock = $bdd->prepare("UPDATE Articles SET quantite = quantite - :quantite WHERE id_art = :id_art AND quantite >= :quantite");
    
    foreach ($_SESSION['panier'] as $item) {
        $stmtCheck = $bdd->prepare("SELECT quantite FROM Articles WHERE id_art = :id_art");
        $stmtCheck->execute([':id_art' => $item['id_article']]);
        $article = $stmtCheck->fetch();
        
        if (!$article || $article['quantite'] < $item['quantite']) {
            throw new Exception("Stock insuffisant pour l'article ID: " . $item['id_article']);
        }
        
        $stmtCommande->execute([
            ':id_art' => $item['id_article'],
            ':id_client' => $_SESSION['client']['id_client'],
            ':quantite' => $item['quantite']
        ]);
        
        $stmtStock->execute([
            ':quantite' => $item['quantite'],
            ':id_art' => $item['id_article']
        ]);
    }
    
    $bdd->commit();
    
    unset($_SESSION['panier']);
    
    header('Location: index.php?commande=success');
    exit;
    
} catch (Exception $e) {
    if ($bdd->inTransaction()) {
        $bdd->rollBack();
    }
    
    error_log("Erreur lors de l'enregistrement de la commande: " . $e->getMessage());
    header('Location: commande.php?error=1');
    exit;
}
?>