
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Customer | Boon Project Desk';

$stmt = $pdo->query("
    SELECT
        c.*,
        COUNT(DISTINCT p.id_project) AS total_project
    FROM customer c
    LEFT JOIN project p
        ON c.id_customer = p.id_customer
    GROUP BY
        c.id_customer,
        c.nama_perusahaan,
        c.contact_person,
        c.nomor_telepon
    ORDER BY c.nama_perusahaan
");

$customers = $stmt->fetchAll();
$totalCustomer = count($customers);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <div class="actions" style="justify-content:space-between; align-items:center">
        <div>
            <p class="muted">DATA MANAGEMENT</p>
            <h1>Customer Management</h1>
            <p class="muted">
                Kelola informasi perusahaan dan pantau seluruh project customer.
            </p>
        </div>

        <a class="btn" href="create.php">
            + Tambah Customer
        </a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="alert">Data customer berhasil disimpan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="alert">Data customer berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="alert">Data customer berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Customer tidak dapat dihapus karena masih digunakan pada data proyek.
        </p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0">
        <p class="muted">Total Customer</p>
        <h2><?= $totalCustomer ?></h2>
        <p>Jumlah perusahaan yang terdaftar dalam sistem.</p>
    </div>

    <h2>Daftar Customer</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Customer</th>
                    <th>Nama Perusahaan</th>
                    <th>Contact Person</th>
                    <th>Nomor Telepon</th>
                    <th>Total Project</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$customers): ?>
                    <tr>
                        <td colspan="6" class="muted">
                            Belum ada data customer.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($c['id_customer']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($c['nama_perusahaan']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($c['contact_person']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($c['nomor_telepon'] ?? '-') ?>
                            </td>

                            <td>
                                <?= (int) $c['total_project'] ?> Project
                            </td>

                            <td>
                                <div class="actions">

                                    <a class="btn secondary small"
                                       href="edit.php?id=<?= urlencode($c['id_customer']) ?>">
                                        Edit
                                    </a>

                                    <form method="post"
                                          action="delete.php"
                                          onsubmit="return confirm('Yakin ingin menghapus customer ini?');">

                                        <input type="hidden"
                                               name="id_customer"
                                               value="<?= htmlspecialchars($c['id_customer']) ?>">

                                        <button class="btn danger small" type="submit">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
