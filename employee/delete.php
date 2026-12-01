
<?php
require_once __DIR__ . '/../config/db.php';

// Penghapusan hanya boleh melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['id_employee'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM employee
        WHERE id_employee = :id
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    if ($stmt->rowCount() > 0) {
        header('Location: index.php?deleted=1');
    } else {
        header('Location: index.php?error=notfound');
    }

    exit;

} catch (PDOException $e) {
    // Employee mungkin masih digunakan pada tabel project
    header('Location: index.php?error=delete');
    exit;
}
