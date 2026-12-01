
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Tambah Customer | Boon Project Desk';
$errors = [];

$data = [
    'id_customer' => '',
    'nama_perusahaan' => '',
    'contact_person' => '',
    'nomor_telepon' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $_) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    
    if ($data['id_customer'] === '') {
        $errors[] = 'ID customer wajib diisi.';
    }

    if ($data['nama_perusahaan'] === '') {
        $errors[] = 'Nama perusahaan wajib diisi.';
    }

    if ($data['contact_person'] === '') {
        $errors[] = 'Contact person wajib diisi.';
    }

    if ($data['nomor_telepon'] !== '' &&
        !preg_match('/^[0-9]{10,15}$/', $data['nomor_telepon'])) {
        $errors[] = 'Nomor telepon harus terdiri dari 10–15 digit angka.';
    }

    // Simpan data
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO customer
                (id_customer, nama_perusahaan, contact_person, nomor_telepon)
                VALUES
                (:id_customer, :nama_perusahaan, :contact_person, :nomor_telepon)
            ");

            $stmt->execute([
                ':id_customer' => $data['id_customer'],
                ':nama_perusahaan' => $data['nama_perusahaan'],
                ':contact_person' => $data['contact_person'],
                ':nomor_telepon' => $data['nomor_telepon'] !== ''
                    ? $data['nomor_telepon']
                    : null
            ]);

            header('Location: index.php?saved=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Data gagal disimpan. Pastikan ID customer belum digunakan.';
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <p class="muted">CUSTOMER MANAGEMENT</p>
    <h1>Tambah Customer</h1>

    <p class="muted">
        Masukkan informasi perusahaan dan kontak customer baru.
    </p>

    <?php foreach ($errors as $error): ?>
        <p class="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post">

        <div class="form-grid">

            <div>
                <label for="id_customer">ID Customer</label>
                <input
                    type="text"
                    id="id_customer"
                    name="id_customer"
                    maxlength="10"
                    required
                    value="<?= htmlspecialchars($data['id_customer']) ?>"
                    placeholder="Contoh: C001"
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
                    placeholder="Masukkan nama perusahaan"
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
                    placeholder="Nama kontak perusahaan"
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
                    value="<?= htmlspecialchars($data['nomor_telepon']) ?>"
                    placeholder="Contoh: 081234567890"
                >
                <small class="muted">
                    Masukkan 10–15 digit angka tanpa spasi atau tanda hubung.
                </small>
            </div>

        </div>

        <div class="form-actions">
            <button class="btn" type="submit">
                Simpan Customer
            </button>

            <a class="btn secondary" href="index.php">
                Batal
            </a>
        </div>

    </form>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
