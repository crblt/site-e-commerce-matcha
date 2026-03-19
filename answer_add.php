<?php
session_start();
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/ia_filter.php';

if (!isset($_SESSION['client'])) { header('Location: connexion.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id_art = (int)($_POST['id_art'] ?? 0);
$id_question = (int)($_POST['id_question'] ?? 0);
$id_parent = (int)($_POST['id_parent'] ?? 0);
$contenu = (string)($_POST['contenu'] ?? '');

if ($id_art <= 0 || $id_question <= 0) { header('Location: index.php'); exit; }

try {
  $res = iaModerate($contenu);
  if (!$res['ok']) {
    header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=vider');
    exit;
  }

  $bdd = getBD();
  $stmt = $bdd->prepare("
    INSERT INTO Reponses (id_question, id_client, id_parent, contenu, contenu_filtre, est_filtre)
    VALUES (:q, :c, :p, :co, :cf, :f)
  ");
  $stmt->execute([
    ':q' => $id_question,
    ':c' => (int)$_SESSION['client']['id_client'],
    ':p' => ($id_parent > 0 ? $id_parent : null),
    ':co' => $contenu,
    ':cf' => $res['text'],
    ':f' => $res['filtered'] ? 1 : 0
  ]);

  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '#questions');
  exit;

} catch (Exception $e) {
  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=db');
  exit;
}
