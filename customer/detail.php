
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Customer Overview | Boon Project Desk';

function e($value) {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}

function statusColor($status) {
    $status = strtolower(trim($status));

    if ($status === 'completed') {
        return 'background:#dcfce7; color:#166534;';
    }

    if ($status === 'in progress') {
        return 'background:#dbeafe; color:#1d4ed8;';
    }

    if ($status === 'planning') {
        return 'background:#fef3c7; color:#92400e;';
    }

    return 'background:#e5e7eb; color:#374151;';
}

// Mengambil ID customer
$idCustomer = $_GET['id'] ?? '';

if ($idCustomer === '') {
    header('Location: index.php');
    exit;
}

// Mengambil informasi customer
$stmt = $pdo->prepare("
    SELECT *
    FROM customer
    WHERE id_customer = ?
");

$stmt->execute([$idCustomer]);
$customer = $stmt->fetch();

if (!$customer) {
    http_response_code(404);
    die('Customer tidak ditemukan.');
}

// Mengambil daftar project customer
$stmt = $pdo->prepare("
    SELECT
        id_project,
        nama_project,
        tanggal_mulai,
        target_selesai,
        status
    FROM project
    WHERE id_customer = ?
    ORDER BY id_project
");

$stmt->execute([$idCustomer]);
$projects = $stmt->fetchAll();

$totalProject = count($projects);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <!-- HEADER CUSTOMER -->
    <div class="actions"
         style="justify-content:space-between; align-items:center">

        <div>
            <p class="muted">CUSTOMER OVERVIEW</p>

            <h1>
                <?= e($customer['nama_perusahaan']) ?>
            </h1>

            <p class="muted">
                ID Customer: <?= e($customer['id_customer']) ?>
            </p>
        </div>

        <a href="index.php" class="btn secondary">
            Kembali
        </a>

    </div>

    <!-- INFORMASI CUSTOMER -->
    <div class="feature-card" style="margin:20px 0">

        <h2>Informasi Customer</h2>

        <p>
            <strong>Nama Perusahaan:</strong>
            <?= e($customer['nama_perusahaan']) ?>
        </p>

        <p>
            <strong>Contact Person:</strong>
            <?= e($customer['contact_person']) ?>
        </p>

        <p>
            <strong>Nomor Telepon:</strong>
            <?= e($customer['nomor_telepon']) ?>
        </p>

    </div>

    <!-- RINGKASAN PROJECT -->
    <div class="feature-card" style="margin:20px 0">

        <p class="muted">Total Project</p>

        <h2><?= $totalProject ?></h2>

        <p>
            Jumlah project yang dimiliki customer ini.
        </p>

    </div>

    <!-- DAFTAR PROJECT CUSTOMER -->
    <h2>Daftar Project Customer</h2>

    <?php if (!$projects): ?>

        <p class="muted">
            Customer ini belum memiliki project.
        </p>

    <?php else: ?>

        <div class="table-wrap">
            <table>

                <thead>
                    <tr>
                        <th>ID Project</th>
                        <th>Nama Project</th>
                        <th>Tanggal Mulai</th>
                        <th>Target Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($projects as $project): ?>

                        <tr>

                            <td>
                                <?= e($project['id_project']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= e($project['nama_project']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= e($project['tanggal_mulai']) ?>
                            </td>

                            <td>
                                <?= e($project['target_selesai']) ?>
                            </td>

                            <td>
                                <span class="status"
                                      style="<?= statusColor($project['status']) ?>">
                                    <?= e($project['status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
