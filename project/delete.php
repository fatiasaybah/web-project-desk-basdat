<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}
$id = trim($_POST['id_project'] ?? '');
if ($id === '') { header('Location: index.php'); exit; }

try {
    $stmt = $pdo->prepare("DELETE FROM project WHERE id_project = :id");
    $stmt->execute([':id'=>$id]);
    header('Location: index.php?deleted=1'); exit;
} catch (PDOException $e) {
    // Misalnya proyek masih direferensikan oleh Requirement/Document.
    header('Location: index.php?error=delete'); exit;
}
