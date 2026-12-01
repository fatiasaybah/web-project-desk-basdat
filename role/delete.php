
<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id_role = trim($_POST['id_role'] ?? '');

if ($id_role === '') {
    header('Location: index.php?error=invalid');
    exit;
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM role
        WHERE id_role = :id_role
    ");

    $stmt->execute([
        ':id_role' => $id_role
    ]);

    if ($stmt->rowCount() > 0) {
        header('Location: index.php?deleted=1');
    } else {
        header('Location: index.php?error=notfound');
    }

    exit;

} catch (PDOException $e) {
    // Role tidak bisa dihapus jika masih digunakan oleh employee
    header('Location: index.php?error=delete');
    exit;
}
