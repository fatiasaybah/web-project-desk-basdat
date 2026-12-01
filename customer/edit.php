
<?php
require_once __DIR__ . '/../config/db.php';

$id = trim($_GET['id'] ?? $_POST['id_customer'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Mengambil data customer
$stmt = $pdo->prepare("
    SELECT * FROM customer
    WHERE id_customer = :id
");
$stmt->execute([':id' => $id]);

$data = $stmt->fetch();

if (!$data) {
    http_response_code(404);
    exit('Customer tidak ditemukan.');
}

$pageTitle = 'Edit Customer | Boon Project Desk';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['nama_perusahaan'] = trim($_POST['nama_perusahaan'] ?? '');
    $data['contact_person'] = trim($_POST['contact_person'] ?? '');
    $data['nomor_telepon'] = trim($_POST['nomor_telepon'] ?? '');

    // Validasi input
    if ($data['nama_perusahaan'] === '') {
        $errors[] = 'Nama perusahaan wajib diisi.';
    }

    if ($data['contact_person'] === '') {
        $errors[] = 'Contact person wajib diisi.';
    }

    if (
        $data['nomor_telepon'] !== '' &&
        !preg_match('/^[0-9]{10,15}$/', $data['nomor_telepon'])
    ) {
        $errors[] = 'Nomor telepon harus terdiri dari 10–15 digit angka.';
    }

    // Memperbarui data
    if (!$errors) {
        try {
            $update = $pdo->prepare("
                UPDATE customer
                SET nama_perusahaan = :nama_perusahaan,
                    contact_person = :contact_person,
                    nomor_telepon = :nomor_telepon
                WHERE id_customer = :id_customer
            ");

            $update->execute([
                ':nama_perusahaan' => $data['nama_perusahaan'],
                ':contact_person' => $data['contact_person'],
                ':nomor_telepon' => $data['nomor_telepon'] !== ''
                    ? $data['nomor_telepon']
                    : null,
                ':id_customer' => $id
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui data customer.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <p class="muted">CUSTOMER MANAGEMENT</p>
    <h1>Edit Customer</h1>

    <p class="muted">
        Perbarui informasi customer yang sudah terdaftar.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <input
            type="hidden"
            name="id_customer"
            value="<?= htmlspecialchars($id) ?>"
        >

        <div class="form-grid">

            <div>
                <label for="id_customer_display">ID Customer</label>
                <input
                    type="text"
                    id="id_customer_display"
                    value="<?= htmlspecialchars($id) ?>"
                    disabled
                >
            </div>

            <div>
                <label for="nama_perusahaan">Nama Perusahaan</label>
                <input
                    type="text"
                    id="nama_perusahaan"
                    name="nama_perusahaan"
                    required
                    value="<?= htmlspecialchars($data['nama_perusahaan']) ?>"
                >
            </div>

            <div>
                <label for="contact_person">Contact Person</label>
                <input
                    type="text"
                    id="contact_person"
                    name="contact_person"
                    required
                    value="<?= htmlspecialchars($data['contact_person']) ?>"
                >
            </div>

            <div>
                <label for="nomor_telepon">Nomor Telepon</label>
                <input
                    type="text"
                    id="nomor_telepon"
                    name="nomor_telepon"
                    maxlength="15"
                    inputmode="numeric"
                    value="<?= htmlspecialchars($data['nomor_telepon'] ?? '') ?>"
                    placeholder="08xxxxxxxxxx"
                >
                <small class="muted">
                    Masukkan 10–15 digit angka.
                </small>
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
