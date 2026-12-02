
<?php
require_once __DIR__ . '/../config/db.php';

// Memastikan penghapusan hanya melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['id_project'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    // Memulai transaction
    $pdo->beginTransaction();

    // 1. Menghapus task yang terhubung dengan requirement project
    $stmt = $pdo->prepare("
        DELETE FROM task
        WHERE no_requirement IN (
            SELECT no_requirement
            FROM requirement
            WHERE id_project = :id
        )
    ");
    $stmt->execute([':id' => $id]);

    // 2. Menghapus requirement
    $stmt = $pdo->prepare("
        DELETE FROM requirement
        WHERE id_project = :id
    ");
    $stmt->execute([':id' => $id]);

    // 3. Menghapus document
    $stmt = $pdo->prepare("
        DELETE FROM document
        WHERE id_project = :id
    ");
    $stmt->execute([':id' => $id]);

    // 4. Menghapus project
    $stmt = $pdo->prepare("
        DELETE FROM project
        WHERE id_project = :id
    ");
    $stmt->execute([':id' => $id]);

    // Menyimpan perubahan jika semua berhasil
    $pdo->commit();

    header('Location: index.php?deleted=1');
    exit;

} catch (PDOException $e) {

    // Membatalkan semua perubahan jika terjadi kesalahan
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Mencatat error untuk pemeriksaan
    error_log($e->getMessage());

    header('Location: index.php?error=delete');
    exit;
}
