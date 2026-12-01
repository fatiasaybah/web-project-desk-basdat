
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Edit Department';
$error = '';

$id = trim($_GET['id'] ?? $_POST['id_department'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT id_department, nama_department
    FROM department
    WHERE id_department = :id
");

$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php?error=notfound');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_department'] ?? '');

    if ($nama === '') {
        $error = 'Nama department wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE department
                SET nama_department = :nama
                WHERE id_department = :id
            ");

            $stmt->execute([
                ':nama' => $nama,
                ':id' => $id
            ]);

            header('Location: index.php?updated=1');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data department.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">DEPARTMENT MANAGEMENT</p>
    <h1>Edit Department</h1>
    <p class="muted">Perbarui informasi departemen perusahaan.</p>

    <?php if ($error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input
            type="hidden"
            name="id_department"
            value="<?= htmlspecialchars($id) ?>"
        >

        <div class="form-grid">
            <div>
                <label>ID Department</label>
                <input
                    type="text"
                    value="<?= htmlspecialchars($data['id_department']) ?>"
                    disabled
                >
            </div>

            <div>
                <label>Nama Department</label>
                <input
                    type="text"
                    name="nama_department"
                    value="<?= htmlspecialchars($_POST['nama_department'] ?? $data['nama_department']) ?>"
                    placeholder="Masukkan nama department"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn secondary" href="index.php">Batal</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
