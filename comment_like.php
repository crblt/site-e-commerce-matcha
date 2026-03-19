<?php
session_start();
require_once __DIR__ . '/bd.php';

if (!isset($_SESSION['client'])) { header('Location: connexion.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id_commentaire = (int)($_POST['id_commentaire'] ?? 0);
$id_art = (int)($_POST['id_art'] ?? 0);

if ($id_commentaire <= 0 || $id_art <= 0) { header('Location: index.php'); exit; }

try {
  $bdd = getBD();

  $stmt = $bdd->prepare("SELECT id_commentaire FROM CommentaireLikes WHERE id_commentaire = :id AND id_client = :c LIMIT 1");
  $stmt->execute([':id' => $id_commentaire, ':c' => (int)$_SESSION['client']['id_client']]);
  $exists = $stmt->fetch();

  if ($exists) {
    $stmt = $bdd->prepare("DELETE FROM CommentaireLikes WHERE id_commentaire = :id AND id_client = :c");
    $stmt->execute([':id' => $id_commentaire, ':c' => (int)$_SESSION['client']['id_client']]);
  } else {
    $stmt = $bdd->prepare("INSERT INTO CommentaireLikes (id_commentaire, id_client) VALUES (:id, :c)");
    $stmt->execute([':id' => $id_commentaire, ':c' => (int)$_SESSION['client']['id_client']]);
  }

  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '#comments');
  exit;

} catch (Exception $e) {
  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=db');
  exit;
}
