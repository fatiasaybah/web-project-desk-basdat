
<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['id_customer'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM customer
        WHERE id_customer = :id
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
    // Gagal jika data masih digunakan oleh tabel lain
    header('Location: index.php?error=delete');
    exit;
}
