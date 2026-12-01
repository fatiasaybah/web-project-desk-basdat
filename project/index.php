
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Daftar Proyek';

$sql = "
    SELECT
        p.id_project,
        p.nama_project,
        p.tanggal_mulai,
        p.target_selesai,
        p.status,
        c.nama_perusahaan,
        e.nama_employee
    FROM project p
    JOIN customer c
        ON c.id_customer = p.id_customer
    JOIN employee e
        ON e.id_employee = p.id_employee
    ORDER BY p.tanggal_mulai DESC, p.id_project
";

$projects = $pdo->query($sql)->fetchAll();

function projectStatusColor($status) {
    if ($status === 'Completed') {
        return 'completed';
    }

    if ($status === 'In Progress') {
        return 'in-progress';
    }

    if ($status === 'Planning') {
        return 'planning';
    }

    return 'default';
}

require __DIR__ . '/../layout/header.php';
?>

<style>
.project-section {
    background: white;
    border: 1px solid #e6ebf2;
    border-radius: 13px;
    padding: 23px;
    box-shadow: 0 3px 12px rgba(36, 59, 112, .035);
}

.project-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.project-heading h2 {
    margin: 0;
    color: #304d9a;
    font-size: 20px;
}

.project-heading p {
    margin: 5px 0 0;
}

.project-table {
    overflow-x: auto;
}

.project-table table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.project-table th,
.project-table td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
}

.project-table th {
    background: #f5f7fb;
    color: #66758b;
    font-size: 11px;
    text-transform: uppercase;
}

.project-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.completed {
    background: #dcfce7;
    color: #166534;
}

.in-progress {
    background: #dbeafe;
    color: #1d4ed8;
}

.planning {
    background: #fef3c7;
    color: #92400e;
}

.default {
    background: #e5e7eb;
    color: #374151;
}

.empty-data {
    color: #8994a5;
    text-align: center;
    padding: 20px;
}

.action-buttons {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

@media(max-width: 700px) {
    .project-section {
        padding: 15px;
    }

    .project-heading {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<section class="project-section">

    <div class="project-heading">

        <div>
            <h2>Daftar Project Customer</h2>
            <p class="muted">
                Daftar proyek yang dikelola perusahaan.
            </p>
        </div>

        <a href="create.php" class="btn">
            + Tambah Proyek
        </a>

    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="alert">Data proyek berhasil disimpan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="alert">Data proyek berhasil dihapus.</p>
    <?php endif; ?>

    <div class="project-table">

        <table>

            <thead>
                <tr>
                    <th>ID Project</th>
                    <th>Nama Project</th>
                    <th>Customer</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal Mulai</th>
                    <th>Target Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$projects): ?>

                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada proyek yang terdaftar.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($projects as $p): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($p['id_project']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['nama_project']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['nama_perusahaan']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['nama_employee']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['tanggal_mulai']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['target_selesai'] ?? '-') ?>
                            </td>

                            <td>
                                <span class="project-badge <?= projectStatusColor($p['status']) ?>">
                                    <?= htmlspecialchars($p['status']) ?>
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="detail.php?id=<?= urlencode($p['id_project']) ?>"
                                        class="btn small"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="edit.php?id=<?= urlencode($p['id_project']) ?>"
                                        class="btn secondary small"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="delete.php?id=<?= urlencode($p['id_project']) ?>"
                                        class="btn danger small"
                                        onclick="return confirm('Yakin ingin menghapus proyek ini?')"
                                    >
                                        Hapus
                                    </a>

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
