
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Task';
$errors = [];

$requirements = $pdo->query("
    SELECT no_requirement, nama_requirement, id_project
    FROM requirement
    ORDER BY no_requirement
")->fetchAll();

$data = [
    'no_task' => '',
    'no_requirement' => '',
    'nama_task' => '',
    'progress' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if (
        $data['no_task'] === '' ||
        $data['no_requirement'] === '' ||
        $data['nama_task'] === ''
    ) {
        $errors[] = 'No Task, Requirement, dan Nama Task wajib diisi.';
    }

    // Memeriksa requirement yang dipilih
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

            $pdo->beginTransaction();

            // Menambahkan Task
            $stmt = $pdo->prepare("
                INSERT INTO task (
                    no_task,
                    no_requirement,
                    nama_task,
                    status,
                    progress
                )
                VALUES (
                    :no_task,
                    :no_requirement,
                    :nama_task,
                    :status,
                    :progress
                )
            ");

            $stmt->execute([
                ':no_task' => $data['no_task'],
                ':no_requirement' => $data['no_requirement'],
                ':nama_task' => $data['nama_task'],
                ':status' => $status,
                ':progress' => $progress
            ]);

            // Memperbarui status Project berdasarkan seluruh Task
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
                ':id_project' => $selectedRequirement['id_project']
            ]);

            $pdo->commit();

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Gagal menyimpan task. Periksa kembali No Task dan Requirement.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <p class="muted">TASK MANAGEMENT</p>

    <h1>Tambah Task</h1>

    <p class="muted">
        Masukkan informasi pekerjaan dan progress task.
        Status project akan diperbarui secara otomatis.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <?php if (empty($requirements)): ?>

        <p class="alert">
            Belum ada data Requirement. Tambahkan Requirement terlebih dahulu sebelum membuat Task.
        </p>

        <div class="actions">

            <a class="btn" href="../requirement/create.php">
                + Tambah Requirement
            </a>

            <a class="btn secondary" href="index.php">
                Kembali
            </a>

        </div>

    <?php else: ?>

        <form method="POST">

            <div class="form-grid">

                <div>
                    <label>No Task</label>

                    <input
                        type="text"
                        name="no_task"
                        value="<?= htmlspecialchars($data['no_task']) ?>"
                        placeholder="Contoh: T006"
                        required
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
                        placeholder="Masukkan nama task"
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
                        value="<?= htmlspecialchars($data['progress']) ?>"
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
                    Simpan Task
                </button>

                <a class="btn secondary" href="index.php">
                    Batal
                </a>

            </div>

        </form>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
