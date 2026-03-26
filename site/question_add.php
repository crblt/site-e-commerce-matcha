<?php
session_start();
require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/ia_filter.php';

if (!isset($_SESSION['client'])) { header('Location: connexion.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id_art = (int)($_POST['id_art'] ?? 0);
$contenu = (string)($_POST['contenu'] ?? '');

if ($id_art <= 0) { header('Location: index.php'); exit; }

try {
  $res = iaModerate($contenu);
  if (!$res['ok']) {
    header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=videq');
    exit;
  }

  $bdd = getBD();


  $stmt = $bdd->prepare("
    SELECT id_question
    FROM Questions
    WHERE id_art = :a
      AND contenu_filtre = :cf
    LIMIT 1
  ");
  $stmt->execute([
    ':a' => $id_art,
    ':cf' => $res['text']
  ]);

  if ($stmt->fetch()) {
    header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=dupq#questions');
    exit;
  }

  $stmt = $bdd->prepare("
    INSERT INTO Questions (id_art, id_client, contenu, contenu_filtre, est_filtre)
    VALUES (:a, :c, :co, :cf, :f)
  ");
  $stmt->execute([
    ':a' => $id_art,
    ':c' => (int)$_SESSION['client']['id_client'],
    ':co' => $contenu,
    ':cf' => $res['text'],
    ':f' => $res['filtered'] ? 1 : 0
  ]);

  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '#questions');
  exit;

} catch (Exception $e) {
  header('Location: articles/article.php?id_art=' . urlencode($id_art) . '&err=db#questions');
  exit;
}
