
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Document Management';

$stmt = $pdo->query("
    SELECT
        d.no_document,
        d.id_project,
        d.jenis_document,
        d.tanggal_document,
        p.nama_project
    FROM document d
    LEFT JOIN project p
        ON d.id_project = p.id_project
    ORDER BY d.no_document
");

$documents = $stmt->fetchAll();
$totalDocument = count($documents);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">
    <div class="actions" style="justify-content:space-between; align-items:center;">
        <div>
            <p class="muted">DOCUMENT MANAGEMENT</p>
            <h1>Data Document</h1>
            <p class="muted">Kelola dokumen yang berkaitan dengan proyek.</p>
        </div>

        <a class="btn" href="create.php">+ Tambah Document</a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="status">Dokumen berhasil ditambahkan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="status">Dokumen berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="status">Dokumen berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">Dokumen gagal diproses. Periksa kembali data yang dimasukkan.</p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0;">
        <p class="muted">Total Document</p>
        <h2><?= $totalDocument ?></h2>
        <p class="muted">Jumlah dokumen yang terdaftar.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Document</th>
                    <th>Nama Project</th>
                    <th>Jenis Document</th>
                    <th>Tanggal Document</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($documents)): ?>
                    <tr>
                        <td colspan="6">Belum ada data document.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($documents as $i => $d): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($d['no_document']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($d['nama_project'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($d['jenis_document']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($d['tanggal_document'] ?? '-') ?>
                            </td>

                            <td>
                                <div class="actions">
                                    <a class="btn secondary small"
                                       href="edit.php?id=<?= urlencode($d['no_document']) ?>">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">

                                        <input type="hidden"
                                               name="no_document"
                                               value="<?= htmlspecialchars($d['no_document']) ?>">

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
