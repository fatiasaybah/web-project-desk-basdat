
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Edit Document';
$errors = [];

$id = trim($_GET['id'] ?? $_POST['no_document'] ?? '');

if ($id === '') {
    header('Location: index.php?error=notfound');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM document
    WHERE no_document = :id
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
    $data['jenis_document'] = trim($_POST['jenis_document'] ?? '');
    $data['tanggal_document'] = trim($_POST['tanggal_document'] ?? '');

    if (
        $data['id_project'] === '' ||
        $data['jenis_document'] === ''
    ) {
        $errors[] = 'Kolom wajib harus diisi.';
    }

    $projectIds = array_column($projects, 'id_project');

    if (
        $data['id_project'] !== '' &&
        !in_array($data['id_project'], $projectIds, true)
    ) {
        $errors[] = 'Project yang dipilih tidak valid.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                UPDATE document
                SET id_project = :id_project,
                    jenis_document = :jenis_document,
                    tanggal_document = :tanggal_document
                WHERE no_document = :id
            ");

            $stmt->execute([
                ':id_project' => $data['id_project'],
                ':jenis_document' => $data['jenis_document'],
                ':tanggal_document' => $data['tanggal_document'] ?: null,
                ':id' => $id
            ]);

            header('Location: index.php?updated=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui dokumen. Periksa kembali data.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">DOCUMENT MANAGEMENT</p>
    <h1>Edit Document</h1>
    <p class="muted">Perbarui informasi dokumen yang berkaitan dengan proyek.</p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <div class="form-grid">

            <div>
                <label>No Document</label>
                <input
                    type="text"
                    value="<?= htmlspecialchars($id) ?>"
                    disabled
                >
                <input
                    type="hidden"
                    name="no_document"
                    value="<?= htmlspecialchars($id) ?>"
                >
            </div>

            <div>
                <label>Project</label>
                <select name="id_project" required>
                    <option value="">-- Pilih Project --</option>

                    <?php foreach ($projects as $p): ?>
                        <option
                            value="<?= htmlspecialchars($p['id_project']) ?>"
                            <?= $data['id_project'] === $p['id_project'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($p['id_project'] . ' - ' . $p['nama_project']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Jenis Document</label>
                <input
                    type="text"
                    name="jenis_document"
                    value="<?= htmlspecialchars($data['jenis_document']) ?>"
                    required
                >
            </div>

            <div>
                <label>Tanggal Document</label>
                <input
                    type="date"
                    name="tanggal_document"
                    value="<?= htmlspecialchars($data['tanggal_document'] ?? '') ?>"
                >
                <p class="muted">Tanggal bersifat opsional.</p>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn secondary" href="index.php">Batal</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
