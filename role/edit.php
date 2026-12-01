
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Edit Role';
$errors = [];

$id_role = trim($_GET['id'] ?? $_POST['id_role'] ?? '');

if ($id_role === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT id_role, nama_role
    FROM role
    WHERE id_role = :id
");

$stmt->execute([':id' => $id_role]);
$role = $stmt->fetch();

if (!$role) {
    header('Location: index.php?error=notfound');
    exit;
}

$nama_role = $role['nama_role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_role = trim($_POST['nama_role'] ?? '');

    if ($nama_role === '') {
        $errors[] = 'Nama Role wajib diisi.';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE role
                SET nama_role = :nama_role
                WHERE id_role = :id_role
            ");

            $stmt->execute([
                ':nama_role' => $nama_role,
                ':id_role' => $id_role
            ]);

            header('Location: index.php?updated=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui data role.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <p class="muted">ROLE MANAGEMENT</p>
    <h1>Edit Role</h1>
    <p class="muted">Perbarui informasi jabatan atau peran pegawai.</p>

    <?php foreach ($errors as $error): ?>
        <p class="alert"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <input
            type="hidden"
            name="id_role"
            value="<?= htmlspecialchars($id_role) ?>"
        >

        <div class="form-grid">
            <div>
                <label>ID Role</label>
                <input
                    type="text"
                    value="<?= htmlspecialchars($id_role) ?>"
                    disabled
                >
            </div>

            <div>
                <label>Nama Role</label>
                <input
                    type="text"
                    name="nama_role"
                    value="<?= htmlspecialchars($nama_role) ?>"
                    placeholder="Masukkan nama role"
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
