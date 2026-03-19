<?php
session_start();
require_once __DIR__ . '/bd.php';

if (!isset($_SESSION['client'])) { header('Location: connexion.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id_reponse = (int)($_POST['id_reponse'] ?? 0);
$id_art = (int)($_POST['id_art'] ?? 0);

if ($id_reponse <= 0 || $id_art <= 0) { header('Location: index.php'); exit; }

try {
  $bdd = getBD();
  $stmt = $bdd->prepare("DELETE FROM Reponses WHERE id_reponse = :r AND id_client = :c");
  $stmt->execute([':r' => $id_reponse, ':c' => (int)$_SESSION['client']['id_client']]);

  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '#questions');
  exit;

} catch (Exception $e) {
  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=db');
  exit;
}
