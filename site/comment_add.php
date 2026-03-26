<?php
session_start();
require_once 'bd.php';

if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}

if (!isset($_POST['id_art'], $_POST['contenu'], $_POST['note'])) {
    header('Location: index.php');
    exit;
}

$id_client = $_SESSION['client']['id_client'];
$id_art = (int) $_POST['id_art'];
$contenu = trim($_POST['contenu']);
$note = (int) $_POST['note'];

if ($note < 1 || $note > 5 || $contenu === '') {
    header('Location: article.php?id=' . $id_art);
    exit;
}

try {
    $bdd = getBD();



    $sqlAchat = "
        SELECT COUNT(*) 
        FROM Commandes c
        JOIN commande_articles ca ON ca.id_commande = c.id_commande
        WHERE c.id_client = ?
          AND ca.id_art = ?
    ";

    $stmtAchat = $bdd->prepare($sqlAchat);
    $stmtAchat->execute([$id_client, $id_art]);

    if ($stmtAchat->fetchColumn() == 0) {
        header('Location: article.php?id=' . $id_art . '&error=achat');
        exit;
    }


    $sqlInsert = "
        INSERT INTO Commentaires (id_client, id_art, contenu, note)
        VALUES (?, ?, ?, ?)
    ";

    $stmtInsert = $bdd->prepare($sqlInsert);
    $stmtInsert->execute([
        $id_client,
        $id_art,
        $contenu,
        $note
    ]);

    header('Location: article.php?id=' . $id_art);

} catch (Exception $e) {
    header('Location: article.php?id=' . $id_art . '&error=db');
}
