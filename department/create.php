
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Department';
$error = '';

$data = [
    'id_department' => '',
    'nama_department' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_department'] = trim($_POST['id_department'] ?? '');
    $data['nama_department'] = trim($_POST['nama_department'] ?? '');

    if ($data['id_department'] === '' || $data['nama_department'] === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO department (id_department, nama_department)
                VALUES (:id, :nama)
            ");

            $stmt->execute([
                ':id' => $data['id_department'],
                ':nama' => $data['nama_department']
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal menyimpan data. Pastikan ID department belum digunakan.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">DEPARTMENT MANAGEMENT</p>
    <h1>Tambah Department</h1>
    <p class="muted">Masukkan informasi departemen baru ke dalam sistem.</p>

    <?php if ($error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-grid">
            <div>
                <label>ID Department</label>
                <input
                    type="text"
                    name="id_department"
                    value="<?= htmlspecialchars($data['id_department']) ?>"
                    placeholder="Contoh: D001"
                    required
                >
            </div>

            <div>
                <label>Nama Department</label>
                <input
                    type="text"
                    name="nama_department"
                    value="<?= htmlspecialchars($data['nama_department']) ?>"
                    placeholder="Contoh: Human Resource"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Simpan Department</button>
            <a class="btn secondary" href="index.php">Batal</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
