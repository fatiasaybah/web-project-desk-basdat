
<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['no_task'] ?? '');

if ($id === '') {
    header('Location: index.php?error=invalid');
    exit;
}

try {

    // Mengambil Project yang memiliki Task tersebut
    $projectStmt = $pdo->prepare("
        SELECT r.id_project
        FROM task t
        JOIN requirement r
            ON r.no_requirement = t.no_requirement
        WHERE t.no_task = :id
    ");

    $projectStmt->execute([':id' => $id]);
    $projectId = $projectStmt->fetchColumn();

    if (!$projectId) {
        header('Location: index.php?error=notfound');
        exit;
    }

    $pdo->beginTransaction();

    // Menghapus Task
    $stmt = $pdo->prepare("
        DELETE FROM task
        WHERE no_task = :id
    ");

    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        $pdo->rollBack();
        header('Location: index.php?error=notfound');
        exit;
    }

    // Menghitung ulang status Project
    $updateProject = $pdo->prepare("
        UPDATE project p
        SET status = (
            SELECT
                CASE
                    WHEN COUNT(*) > 0
                        AND COUNT(*) FILTER (
                            WHERE t.progress = 100
                        ) = COUNT(*)
                    THEN 'Completed'

                    WHEN COALESCE(MAX(t.progress), 0) > 0
                    THEN 'In Progress'

                    ELSE 'Planning'
                END
            FROM requirement r
            JOIN task t
                ON t.no_requirement = r.no_requirement
            WHERE r.id_project = p.id_project
        )
        WHERE p.id_project = :id_project
    ");

    $updateProject->execute([
        ':id_project' => $projectId
    ]);

    $pdo->commit();

    header('Location: index.php?deleted=1');
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    header('Location: index.php?error=delete');
    exit;
}
