
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Document';
$errors = [];

$projects = $pdo->query("
    SELECT id_project, nama_project
    FROM project
    ORDER BY nama_project
")->fetchAll();

$data = [
    'no_document' => '',
    'id_project' => '',
    'jenis_document' => '',
    'tanggal_document' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if (
        $data['no_document'] === '' ||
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
                INSERT INTO document
                (no_document, id_project, jenis_document, tanggal_document)
                VALUES
                (:no_document, :id_project, :jenis_document, :tanggal_document)
            ");

            $stmt->execute([
                ':no_document' => $data['no_document'],
                ':id_project' => $data['id_project'],
                ':jenis_document' => $data['jenis_document'],
                ':tanggal_document' => $data['tanggal_document'] ?: null
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan dokumen. Periksa kembali No Document dan Project.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">DOCUMENT MANAGEMENT</p>
    <h1>Tambah Document</h1>
    <p class="muted">Masukkan informasi dokumen yang berkaitan dengan proyek.</p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <?php if (empty($projects)): ?>
        <p class="alert">
            Belum ada data Project. Tambahkan Project terlebih dahulu sebelum membuat Document.
        </p>

        <div class="actions">
            <a class="btn" href="../project/create.php">
                + Tambah Project
            </a>
            <a class="btn secondary" href="index.php">Kembali</a>
        </div>

    <?php else: ?>

        <form method="POST">
            <div class="form-grid">

                <div>
                    <label>No Document</label>
                    <input
                        type="text"
                        name="no_document"
                        value="<?= htmlspecialchars($data['no_document']) ?>"
                        placeholder="Contoh: DOC001"
                        required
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
                        placeholder="Contoh: Proposal"
                        required
                    >
                </div>

                <div>
                    <label>Tanggal Document</label>
                    <input
                        type="date"
                        name="tanggal_document"
                        value="<?= htmlspecialchars($data['tanggal_document']) ?>"
                    >
                    <p class="muted">Tanggal bersifat opsional.</p>
                </div>

            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Document</button>
                <a class="btn secondary" href="index.php">Batal</a>
            </div>
        </form>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
