
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Employee Management | Boon Project Desk';

$stmt = $pdo->query("
    SELECT
        e.id_employee,
        e.nama_employee,
        e.email,
        d.nama_department,
        r.nama_role
    FROM employee e
    LEFT JOIN department d
        ON e.department_id = d.id_department
    LEFT JOIN role r
        ON e.id_role = r.id_role
    ORDER BY e.nama_employee
");

$employees = $stmt->fetchAll();
$totalEmployee = count($employees);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <!-- HEADER -->
    <div class="actions" style="justify-content:space-between; align-items:center">
        <div>
            <p class="muted">EMPLOYEE MANAGEMENT</p>
            <h1>Data Employee</h1>
            <p class="muted">
                Kelola informasi pegawai, department, dan jabatan perusahaan.
            </p>
        </div>

        <a class="btn" href="create.php">
            + Tambah Employee
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['saved'])): ?>
        <p class="alert">Data employee berhasil disimpan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="alert">Data employee berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Data employee gagal dihapus. Employee mungkin masih digunakan pada data project.
        </p>
    <?php endif; ?>

    <!-- TOTAL EMPLOYEE -->
    <div class="feature-card" style="margin:20px 0">
        <p class="muted">Total Employee</p>
        <h2><?= $totalEmployee ?></h2>
        <p>Jumlah pegawai yang terdaftar dalam sistem.</p>
    </div>

    <!-- TABEL EMPLOYEE -->
    <h2>Daftar Employee</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID Employee</th>
                    <th>Nama Employee</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$employees): ?>
                    <tr>
                        <td colspan="6" class="muted">
                            Belum ada data employee.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($employee['id_employee']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($employee['nama_employee']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['nama_department'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['nama_role'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($employee['email']) ?>
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        class="btn secondary small"
                                        href="edit.php?id=<?= urlencode($employee['id_employee']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="post"
                                        action="delete.php"
                                        onsubmit="return confirm('Yakin ingin menghapus employee ini?');"
                                    >
                                        <input
                                            type="hidden"
                                            name="id_employee"
                                            value="<?= htmlspecialchars($employee['id_employee']) ?>"
                                        >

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
