
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Department Management';

$departments = $pdo->query("
    SELECT id_department, nama_department
    FROM department
    ORDER BY id_department
")->fetchAll();

$totalDepartment = count($departments);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <div class="actions" style="justify-content:space-between; align-items:center;">
        <div>
            <p class="muted">DEPARTMENT MANAGEMENT</p>
            <h1>Data Department</h1>
            <p class="muted">Kelola data departemen dalam perusahaan.</p>
        </div>

        <a class="btn" href="create.php">+ Tambah Department</a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="status">Data department berhasil ditambahkan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="status">Data department berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="status">Data department berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Data gagal dihapus atau diproses. 
            Department mungkin masih digunakan oleh employee.
        </p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0;">
        <p class="muted">Total Department</p>
        <h2><?= $totalDepartment ?></h2>
        <p class="muted">Jumlah departemen yang terdaftar.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Department</th>
                    <th>Nama Department</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($departments)): ?>
                    <tr>
                        <td colspan="4">Belum ada data department.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($departments as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($row['id_department']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['nama_department']) ?>
                            </td>

                            <td>
                                <div class="actions">
                                    <a class="btn secondary small"
                                       href="edit.php?id=<?= urlencode($row['id_department']) ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="delete.php"
                                          onsubmit="return confirm('Yakin ingin menghapus department ini?')">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= htmlspecialchars($row['id_department']) ?>">

                                        <button class="btn danger small" type="submit">
                                            Delete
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
