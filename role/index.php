
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Role Management';

$roles = $pdo->query("
    SELECT id_role, nama_role
    FROM role
    ORDER BY id_role
")->fetchAll();

$totalRole = count($roles);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <div class="actions" style="justify-content:space-between; align-items:center;">
        <div>
            <p class="muted">ROLE MANAGEMENT</p>
            <h1>Data Role</h1>
            <p class="muted">Kelola jabatan dan peran pegawai dalam perusahaan.</p>
        </div>

        <a class="btn" href="create.php">+ Tambah Role</a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="status">Data role berhasil ditambahkan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="status">Data role berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="status">Data role berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Data gagal diproses. Role mungkin masih digunakan oleh employee.
        </p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0;">
        <p class="muted">Total Role</p>
        <h2><?= $totalRole ?></h2>
        <p class="muted">Jumlah jabatan yang terdaftar.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Role</th>
                    <th>Nama Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($roles)): ?>
                    <tr>
                        <td colspan="4">Belum ada data role.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($roles as $i => $role): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($role['id_role']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($role['nama_role']) ?>
                            </td>

                            <td>
                                <div class="actions">
                                    <a class="btn secondary small"
                                       href="edit.php?id=<?= urlencode($role['id_role']) ?>">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus role ini?')">

                                        <input type="hidden"
                                               name="id_role"
                                               value="<?= htmlspecialchars($role['id_role']) ?>">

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
