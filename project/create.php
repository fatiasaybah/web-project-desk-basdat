
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Proyek';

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

$errors = [];

$data = [
    'id_project' => '',
    'nama_project' => '',
    'id_customer' => '',
    'id_employee' => '',
    'tanggal_mulai' => '',
    'target_selesai' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $_) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['id_project'] === '') {
        $errors[] = 'ID proyek wajib diisi.';
    }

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

            $stmt = $pdo->prepare("
                INSERT INTO project (
                    id_project,
                    id_customer,
                    id_employee,
                    nama_project,
                    tanggal_mulai,
                    target_selesai,
                    status
                )
                VALUES (
                    :id_project,
                    :id_customer,
                    :id_employee,
                    :nama_project,
                    :tanggal_mulai,
                    :target_selesai,
                    'Planning'
                )
            ");

            $stmt->execute([
                ':id_project' => $data['id_project'],
                ':id_customer' => $data['id_customer'],
                ':id_employee' => $data['id_employee'],
                ':nama_project' => $data['nama_project'],
                ':tanggal_mulai' => $data['tanggal_mulai'],
                ':target_selesai' => $data['target_selesai'] !== ''
                    ? $data['target_selesai']
                    : null
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan. Pastikan ID belum digunakan dan Customer/Employee valid.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <h1>Tambah Proyek</h1>

    <p class="muted">
        Isi data berikut untuk mencatat proyek baru.
        Status proyek akan ditentukan otomatis berdasarkan progress Task.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <?php if (!$customers || !$employees): ?>

        <p class="alert">
            Data Customer dan Employee harus tersedia terlebih dahulu di database.
        </p>

    <?php else: ?>

        <form method="post">

            <div class="form-grid">

                <div>
                    <label for="id_project">ID Proyek</label>

                    <input
                        id="id_project"
                        name="id_project"
                        maxlength="10"
                        required
                        value="<?= htmlspecialchars($data['id_project']) ?>"
                        placeholder="P006"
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

                        <option value="">Pilih customer</option>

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

                        <option value="">Pilih pegawai</option>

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
                        value="<?= htmlspecialchars($data['target_selesai']) ?>"
                    >
                </div>

            </div>

            <div class="form-actions">

                <button class="btn" type="submit">
                    Simpan Proyek
                </button>

                <a class="btn secondary" href="index.php">
                    Batal
                </a>

            </div>

        </form>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
