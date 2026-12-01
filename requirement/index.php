
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Requirement Management';

$stmt = $pdo->query("
    SELECT
        r.no_requirement,
        r.id_project,
        r.nama_requirement,
        r.deskripsi,
        p.nama_project
    FROM requirement r
    LEFT JOIN project p
        ON r.id_project = p.id_project
    ORDER BY r.no_requirement
");

$requirements = $stmt->fetchAll();
$totalRequirement = count($requirements);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <div class="actions" style="justify-content:space-between; align-items:center;">
        <div>
            <p class="muted">REQUIREMENT MANAGEMENT</p>
            <h1>Data Requirement</h1>
            <p class="muted">
                Kelola kebutuhan dan spesifikasi setiap proyek.
            </p>
        </div>

        <a class="btn" href="create.php">
            + Tambah Requirement
        </a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="status">
            Data requirement berhasil ditambahkan.
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="status">
            Data requirement berhasil diperbarui.
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="status">
            Data requirement berhasil dihapus.
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Data gagal diproses. Periksa kembali relasi database.
        </p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0;">
        <p class="muted">Total Requirement</p>
        <h2><?= $totalRequirement ?></h2>
        <p class="muted">
            Jumlah kebutuhan proyek yang terdaftar.
        </p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Requirement</th>
                    <th>Nama Proyek</th>
                    <th>Nama Requirement</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($requirements)): ?>
                    <tr>
                        <td colspan="6">
                            Belum ada data requirement.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requirements as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($r['no_requirement']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['nama_project'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['nama_requirement']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['deskripsi'] ?? '-') ?>
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        class="btn secondary small"
                                        href="edit.php?id=<?= urlencode($r['no_requirement']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus requirement ini?')"
                                    >
                                        <input
                                            type="hidden"
                                            name="no_requirement"
                                            value="<?= htmlspecialchars($r['no_requirement']) ?>"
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
