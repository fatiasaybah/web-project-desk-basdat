
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Role';
$errors = [];

$data = [
    'id_role' => '',
    'nama_role' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_role'] = trim($_POST['id_role'] ?? '');
    $data['nama_role'] = trim($_POST['nama_role'] ?? '');

    if ($data['id_role'] === '') {
        $errors[] = 'ID Role wajib diisi.';
    }

    if ($data['nama_role'] === '') {
        $errors[] = 'Nama Role wajib diisi.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO role (id_role, nama_role)
                VALUES (:id_role, :nama_role)
            ");

            $stmt->execute([
                ':id_role' => $data['id_role'],
                ':nama_role' => $data['nama_role']
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan data. Pastikan ID Role belum digunakan.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">ROLE MANAGEMENT</p>
    <h1>Tambah Role</h1>
    <p class="muted">Masukkan informasi jabatan atau peran pegawai baru.</p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <div class="form-grid">
            <div>
                <label>ID Role</label>
                <input
                    type="text"
                    name="id_role"
                    value="<?= htmlspecialchars($data['id_role']) ?>"
                    placeholder="Contoh: R001"
                    required
                >
            </div>

            <div>
                <label>Nama Role</label>
                <input
                    type="text"
                    name="nama_role"
                    value="<?= htmlspecialchars($data['nama_role']) ?>"
                    placeholder="Contoh: Project Manager"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Simpan Role</button>
            <a class="btn secondary" href="index.php">Batal</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
