
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Requirement';
$errors = [];

$projects = $pdo->query("
    SELECT id_project, nama_project
    FROM project
    ORDER BY nama_project
")->fetchAll();

$data = [
    'no_requirement' => '',
    'id_project' => '',
    'nama_requirement' => '',
    'deskripsi' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    foreach (['no_requirement', 'id_project', 'nama_requirement'] as $field) {
        if ($data[$field] === '') {
            $errors[] = 'No Requirement, Project, dan Nama Requirement wajib diisi.';
            break;
        }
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
                INSERT INTO requirement
                (
                    no_requirement,
                    id_project,
                    nama_requirement,
                    deskripsi,
                    status
                )
                VALUES
                (
                    :no_requirement,
                    :id_project,
                    :nama_requirement,
                    :deskripsi,
                    :status
                )
            ");

            $stmt->execute([
                ':no_requirement' => $data['no_requirement'],
                ':id_project' => $data['id_project'],
                ':nama_requirement' => $data['nama_requirement'],
                ':deskripsi' => $data['deskripsi'] !== ''
                    ? $data['deskripsi']
                    : null,
                ':status' => 'Planning'
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan data. Periksa No Requirement dan Project yang dipilih.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">REQUIREMENT MANAGEMENT</p>
    <h1>Tambah Requirement</h1>
    <p class="muted">
        Masukkan kebutuhan dan spesifikasi untuk suatu proyek.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <div class="form-grid">

            <div>
                <label>No Requirement</label>
                <input
                    type="text"
                    name="no_requirement"
                    value="<?= htmlspecialchars($data['no_requirement']) ?>"
                    placeholder="Contoh: REQ006"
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
                            <?= $data['id_project'] === (string) $p['id_project'] ? 'selected' : '' ?>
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
                    placeholder="Masukkan nama requirement"
                    required
                >
            </div>

            <div style="grid-column:1 / -1;">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    rows="4"
                    placeholder="Jelaskan kebutuhan atau spesifikasi proyek..."
                ><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn" type="submit">
                Simpan Requirement
            </button>

            <a class="btn secondary" href="index.php">
                Batal
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
