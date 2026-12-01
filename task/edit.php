
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Edit Task';
$errors = [];

$id = trim($_GET['id'] ?? $_POST['no_task'] ?? '');

if ($id === '') {
    header('Location: index.php?error=notfound');
    exit;
}

// Mengambil data Task
$stmt = $pdo->prepare("
    SELECT *
    FROM task
    WHERE no_task = :id
");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php?error=notfound');
    exit;
}

// Mengambil seluruh Requirement beserta Projectnya
$requirements = $pdo->query("
    SELECT no_requirement, nama_requirement, id_project
    FROM requirement
    ORDER BY no_requirement
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['no_requirement'] = trim($_POST['no_requirement'] ?? '');
    $data['nama_task'] = trim($_POST['nama_task'] ?? '');
    $data['progress'] = trim($_POST['progress'] ?? '');

    if (
        $data['no_requirement'] === '' ||
        $data['nama_task'] === ''
    ) {
        $errors[] = 'Requirement dan Nama Task wajib diisi.';
    }

    // Memeriksa Requirement yang dipilih
    $selectedRequirement = null;

    foreach ($requirements as $requirement) {
        if ($requirement['no_requirement'] === $data['no_requirement']) {
            $selectedRequirement = $requirement;
            break;
        }
    }

    if (
        $data['no_requirement'] !== '' &&
        $selectedRequirement === null
    ) {
        $errors[] = 'Requirement yang dipilih tidak valid.';
    }

    // Validasi progress
    if (
        $data['progress'] !== '' &&
        (
            !ctype_digit($data['progress']) ||
            (int) $data['progress'] < 0 ||
            (int) $data['progress'] > 100
        )
    ) {
        $errors[] = 'Progress harus berupa angka dari 0 sampai 100.';
    }

    if (empty($errors)) {

        if ($data['progress'] === '') {
            $progress = null;
            $status = 'Planning';
        } else {
            $progress = (int) $data['progress'];

            if ($progress === 0) {
                $status = 'Planning';
            } elseif ($progress === 100) {
                $status = 'Completed';
            } else {
                $status = 'In Progress';
            }
        }

        try {

            // Mengambil Project asal sebelum Task diubah
            $oldProjectStmt = $pdo->prepare("
                SELECT r.id_project
                FROM task t
                JOIN requirement r
                    ON r.no_requirement = t.no_requirement
                WHERE t.no_task = :id
            ");

            $oldProjectStmt->execute([':id' => $id]);
            $oldProjectId = $oldProjectStmt->fetchColumn();

            $newProjectId = $selectedRequirement['id_project'];

            $pdo->beginTransaction();

            // Memperbarui Task
            $stmt = $pdo->prepare("
                UPDATE task
                SET no_requirement = :no_requirement,
                    nama_task = :nama_task,
                    status = :status,
                    progress = :progress
                WHERE no_task = :id
            ");

            $stmt->execute([
                ':no_requirement' => $data['no_requirement'],
                ':nama_task' => $data['nama_task'],
                ':status' => $status,
                ':progress' => $progress,
                ':id' => $id
            ]);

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

            // Memperbarui Project lama
            $updateProject->execute([
                ':id_project' => $oldProjectId
            ]);

            // Memperbarui Project baru jika berbeda
            if ($newProjectId !== $oldProjectId) {
                $updateProject->execute([
                    ':id_project' => $newProjectId
                ]);
            }

            $pdo->commit();

            header('Location: index.php?updated=1');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Gagal memperbarui task. Periksa kembali data yang dimasukkan.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <p class="muted">TASK MANAGEMENT</p>

    <h1>Edit Task</h1>

    <p class="muted">
        Perbarui informasi pekerjaan dan progress task.
        Status project akan diperbarui secara otomatis.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST">

        <div class="form-grid">

            <div>
                <label>No Task</label>

                <input
                    type="text"
                    value="<?= htmlspecialchars($id) ?>"
                    disabled
                >

                <input
                    type="hidden"
                    name="no_task"
                    value="<?= htmlspecialchars($id) ?>"
                >
            </div>

            <div>
                <label>Requirement</label>

                <select name="no_requirement" required>

                    <option value="">-- Pilih Requirement --</option>

                    <?php foreach ($requirements as $r): ?>

                        <option
                            value="<?= htmlspecialchars($r['no_requirement']) ?>"
                            <?= $data['no_requirement'] === $r['no_requirement'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars(
                                $r['no_requirement'] . ' - ' . $r['nama_requirement']
                            ) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label>Nama Task</label>

                <input
                    type="text"
                    name="nama_task"
                    value="<?= htmlspecialchars($data['nama_task']) ?>"
                    required
                >
            </div>

            <div>
                <label>Progress (%)</label>

                <input
                    type="number"
                    name="progress"
                    min="0"
                    max="100"
                    value="<?= htmlspecialchars((string) ($data['progress'] ?? '')) ?>"
                    placeholder="Kosongkan jika belum diisi"
                >

                <small class="muted">
                    0% = Belum Dimulai, 1–99% = In Progress,
                    100% = Completed. Progress boleh dikosongkan.
                </small>
            </div>

        </div>

        <div class="form-actions">

            <button class="btn" type="submit">
                Simpan Perubahan
            </button>

            <a class="btn secondary" href="index.php">
                Batal
            </a>

        </div>

    </form>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
