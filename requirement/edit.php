
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Edit Requirement';
$errors = [];

$id = trim($_GET['id'] ?? $_POST['no_requirement'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM requirement
    WHERE no_requirement = :id
");

$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php?error=notfound');
    exit;
}

$projects = $pdo->query("
    SELECT id_project, nama_project
    FROM project
    ORDER BY nama_project
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_project'] = trim($_POST['id_project'] ?? '');
    $data['nama_requirement'] = trim($_POST['nama_requirement'] ?? '');
    $data['deskripsi'] = trim($_POST['deskripsi'] ?? '');

    if (
        $data['id_project'] === '' ||
        $data['nama_requirement'] === ''
    ) {
        $errors[] = 'Project dan Nama Requirement wajib diisi.';
    }

    $projectIds = array_column($projects, 'id_project');

    if (
        $data['id_project'] !== '' &&
        !in_array($data['id_project'], $projectIds, true)
    ) {
        $errors[] = 'Project yang dipilih tidak ditemukan.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE requirement
                SET id_project = :id_project,
                    nama_requirement = :nama_requirement,
                    deskripsi = :deskripsi
                WHERE no_requirement = :id
            ");

            $stmt->execute([
                ':id_project' => $data['id_project'],
                ':nama_requirement' => $data['nama_requirement'],
                ':deskripsi' => $data['deskripsi'] !== ''
                    ? $data['deskripsi']
                    : null,
                ':id' => $id
            ]);

            header('Location: index.php?updated=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui data. Periksa kembali data yang dimasukkan.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">REQUIREMENT MANAGEMENT</p>
    <h1>Edit Requirement</h1>
    <p class="muted">
        Perbarui kebutuhan dan spesifikasi proyek.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <input
            type="hidden"
            name="no_requirement"
            value="<?= htmlspecialchars($id) ?>"
        >

        <div class="form-grid">

            <div>
                <label>No Requirement</label>
                <input
                    type="text"
                    value="<?= htmlspecialchars($id) ?>"
                    disabled
                >
            </div>

            <div>
                <label>Project</label>
                <select name="id_project" required>
                    <option value="">-- Pilih Project --</option>

                    <?php foreach ($projects as $p): ?>
                        <option
                            value="<?= htmlspecialchars($p['id_project']) ?>"
                            <?= (string) $data['id_project'] === (string) $p['id_project'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($p['id_project'] . ' - ' . $p['nama_project']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Nama Requirement</label>
                <input
                    type="text"
                    name="nama_requirement"
                    value="<?= htmlspecialchars($data['nama_requirement']) ?>"
                    required
                >
            </div>

            <div style="grid-column:1 / -1;">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    rows="4"
                    placeholder="Masukkan deskripsi requirement..."
                ><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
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
