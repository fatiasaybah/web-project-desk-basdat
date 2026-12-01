
<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['no_requirement'] ?? '');

if ($id === '') {
    header('Location: index.php?error=invalid');
    exit;
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM requirement
        WHERE no_requirement = :id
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
    // Requirement tidak bisa dihapus jika masih digunakan oleh Task
    header('Location: index.php?error=delete');
    exit;
}
