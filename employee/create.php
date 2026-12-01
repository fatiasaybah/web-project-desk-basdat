
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Employee | Boon Project Desk';
$errors = [];

// Mengambil data department
$departments = $pdo->query("
    SELECT id_department, nama_department
    FROM department
    ORDER BY nama_department
")->fetchAll();

// Mengambil data role
$roles = $pdo->query("
    SELECT id_role, nama_role
    FROM role
    ORDER BY nama_role
")->fetchAll();

// Data awal
$data = [
    'id_employee' => '',
    'nama_employee' => '',
    'department_id' => '',
    'id_role' => '',
    'email' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $_) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // Validasi input wajib
    if ($data['id_employee'] === '') {
        $errors[] = 'ID employee wajib diisi.';
    }

    if ($data['nama_employee'] === '') {
        $errors[] = 'Nama employee wajib diisi.';
    }

    if ($data['department_id'] === '') {
        $errors[] = 'Department wajib dipilih.';
    }

    if ($data['id_role'] === '') {
        $errors[] = 'Role wajib dipilih.';
    }

    if ($data['email'] === '') {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    // Validasi pilihan department dan role
    $validDepartments = array_column($departments, 'id_department');
    $validRoles = array_column($roles, 'id_role');

    if (
        $data['department_id'] !== '' &&
        !in_array($data['department_id'], $validDepartments, true)
    ) {
        $errors[] = 'Department yang dipilih tidak valid.';
    }

    if (
        $data['id_role'] !== '' &&
        !in_array($data['id_role'], $validRoles, true)
    ) {
        $errors[] = 'Role yang dipilih tidak valid.';
    }

    // Simpan data
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO employee
                (id_employee, nama_employee, department_id, id_role, email)
                VALUES
                (:id_employee, :nama_employee, :department_id, :id_role, :email)
            ");

            $stmt->execute([
                ':id_employee' => $data['id_employee'],
                ':nama_employee' => $data['nama_employee'],
                ':department_id' => $data['department_id'],
                ':id_role' => $data['id_role'],
                ':email' => $data['email']
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan employee. Periksa ID employee dan email agar tidak duplikat.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <p class="muted">EMPLOYEE MANAGEMENT</p>
    <h1>Tambah Employee</h1>

    <p class="muted">
        Masukkan informasi pegawai, department, dan jabatan.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <div class="form-grid">

            <div>
                <label for="id_employee">ID Employee</label>
                <input
                    type="text"
                    id="id_employee"
                    name="id_employee"
                    required
                    value="<?= htmlspecialchars($data['id_employee']) ?>"
                    placeholder="Contoh: E001"
                >
            </div>

            <div>
                <label for="nama_employee">Nama Employee</label>
                <input
                    type="text"
                    id="nama_employee"
                    name="nama_employee"
                    required
                    value="<?= htmlspecialchars($data['nama_employee']) ?>"
                    placeholder="Masukkan nama employee"
                >
            </div>

            <div>
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id" required>
                    <option value="">-- Pilih Department --</option>

                    <?php foreach ($departments as $department): ?>
                        <option
                            value="<?= htmlspecialchars($department['id_department']) ?>"
                            <?= $data['department_id'] === $department['id_department'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($department['nama_department']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="id_role">Role</label>
                <select id="id_role" name="id_role" required>
                    <option value="">-- Pilih Role --</option>

                    <?php foreach ($roles as $role): ?>
                        <option
                            value="<?= htmlspecialchars($role['id_role']) ?>"
                            <?= $data['id_role'] === $role['id_role'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($role['nama_role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars($data['email']) ?>"
                    placeholder="nama@email.com"
                >
            </div>

        </div>

        <div class="form-actions">
            <button class="btn" type="submit">
                Simpan Employee
            </button>

            <a class="btn secondary" href="index.php">
                Batal
            </a>
        </div>

    </form>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
