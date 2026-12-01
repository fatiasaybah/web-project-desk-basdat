
<?php
require_once __DIR__ . '/../config/db.php';

$id = trim($_GET['id'] ?? $_POST['id_project'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM project
    WHERE id_project = :id
");

$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    http_response_code(404);
    exit('Proyek tidak ditemukan.');
}

$customers = $pdo->query("
    SELECT id_customer, nama_perusahaan
    FROM customer
    ORDER BY nama_perusahaan
")->fetchAll();

$employees = $pdo->query("
    SELECT id_employee, nama_employee
    FROM employee
    ORDER BY nama_employee
")->fetchAll();

$pageTitle = 'Edit Proyek';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['nama_project'] = trim($_POST['nama_project'] ?? '');
    $data['id_customer'] = trim($_POST['id_customer'] ?? '');
    $data['id_employee'] = trim($_POST['id_employee'] ?? '');
    $data['tanggal_mulai'] = trim($_POST['tanggal_mulai'] ?? '');
    $data['target_selesai'] = trim($_POST['target_selesai'] ?? '');

    if ($data['nama_project'] === '') {
        $errors[] = 'Nama proyek wajib diisi.';
    }

    if ($data['id_customer'] === '') {
        $errors[] = 'Customer wajib dipilih.';
    }

    if ($data['id_employee'] === '') {
        $errors[] = 'Pegawai penanggung jawab wajib dipilih.';
    }

    if ($data['tanggal_mulai'] === '') {
        $errors[] = 'Tanggal mulai wajib diisi.';
    }

    if (
        $data['target_selesai'] !== '' &&
        $data['tanggal_mulai'] !== '' &&
        $data['target_selesai'] < $data['tanggal_mulai']
    ) {
        $errors[] = 'Target selesai tidak boleh sebelum tanggal mulai.';
    }

    // Validasi customer
    $validCustomer = false;

    foreach ($customers as $customer) {
        if ($customer['id_customer'] === $data['id_customer']) {
            $validCustomer = true;
            break;
        }
    }

    if (!$validCustomer) {
        $errors[] = 'Customer yang dipilih tidak valid.';
    }

    // Validasi employee
    $validEmployee = false;

    foreach ($employees as $employee) {
        if ($employee['id_employee'] === $data['id_employee']) {
            $validEmployee = true;
            break;
        }
    }

    if (!$validEmployee) {
        $errors[] = 'Pegawai yang dipilih tidak valid.';
    }

    if (!$errors) {
        try {

            $update = $pdo->prepare("
                UPDATE project
                SET
                    id_customer = :id_customer,
                    id_employee = :id_employee,
                    nama_project = :nama_project,
                    tanggal_mulai = :tanggal_mulai,
                    target_selesai = :target_selesai
                WHERE id_project = :id_project
            ");

            $update->execute([
                ':id_customer' => $data['id_customer'],
                ':id_employee' => $data['id_employee'],
                ':nama_project' => $data['nama_project'],
                ':tanggal_mulai' => $data['tanggal_mulai'],
                ':target_selesai' => $data['target_selesai'] !== ''
                    ? $data['target_selesai']
                    : null,
                ':id_project' => $id
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui proyek. Pastikan data yang dimasukkan valid.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <h1>Edit Proyek</h1>

    <p class="muted">
        ID proyek: <?= htmlspecialchars($id) ?>
    </p>

    <p class="muted">
        Status proyek diperbarui otomatis berdasarkan progress seluruh Task.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <input
            type="hidden"
            name="id_project"
            value="<?= htmlspecialchars($id) ?>"
        >

        <div class="form-grid">

            <div>
                <label>ID Proyek</label>

                <input
                    value="<?= htmlspecialchars($id) ?>"
                    disabled
                >
            </div>

            <div>
                <label for="nama_project">Nama Proyek</label>

                <input
                    id="nama_project"
                    name="nama_project"
                    maxlength="150"
                    required
                    value="<?= htmlspecialchars($data['nama_project']) ?>"
                >
            </div>

            <div>
                <label for="id_customer">Customer</label>

                <select id="id_customer" name="id_customer" required>

                    <?php foreach ($customers as $c): ?>

                        <option
                            value="<?= htmlspecialchars($c['id_customer']) ?>"
                            <?= $data['id_customer'] === $c['id_customer'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($c['nama_perusahaan']) ?>
                            (<?= htmlspecialchars($c['id_customer']) ?>)
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label for="id_employee">Penanggung Jawab</label>

                <select id="id_employee" name="id_employee" required>

                    <?php foreach ($employees as $e): ?>

                        <option
                            value="<?= htmlspecialchars($e['id_employee']) ?>"
                            <?= $data['id_employee'] === $e['id_employee'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($e['nama_employee']) ?>
                            (<?= htmlspecialchars($e['id_employee']) ?>)
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label for="tanggal_mulai">Tanggal Mulai</label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    required
                    value="<?= htmlspecialchars($data['tanggal_mulai']) ?>"
                >
            </div>

            <div>
                <label for="target_selesai">Target Selesai</label>

                <input
                    type="date"
                    id="target_selesai"
                    name="target_selesai"
                    value="<?= htmlspecialchars($data['target_selesai'] ?? '') ?>"
                >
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
