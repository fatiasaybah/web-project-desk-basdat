
<?php
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Task Management';

$stmt = $pdo->query("
    SELECT
        t.no_task,
        t.no_requirement,
        t.nama_task,
        t.status,
        t.progress,
        r.nama_requirement
    FROM task t
    LEFT JOIN requirement r
        ON t.no_requirement = r.no_requirement
    ORDER BY t.no_task
");

$tasks = $stmt->fetchAll();
$totalTask = count($tasks);

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <div class="actions" style="justify-content:space-between; align-items:center;">

        <div>
            <p class="muted">TASK MANAGEMENT</p>
            <h1>Data Task</h1>
            <p class="muted">
                Kelola pekerjaan dan progres setiap requirement.
            </p>
        </div>

        <a class="btn" href="create.php">
            + Tambah Task
        </a>

    </div>

    <?php if (isset($_GET['saved'])): ?>
        <p class="status">Data task berhasil ditambahkan.</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="status">Data task berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="status">Data task berhasil dihapus.</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p class="alert">
            Data task gagal diproses. Periksa kembali data database.
        </p>
    <?php endif; ?>

    <div class="feature-card" style="margin:20px 0;">

        <p class="muted">Total Task</p>

        <h2><?= $totalTask ?></h2>

        <p class="muted">
            Jumlah pekerjaan yang terdaftar.
        </p>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>No Task</th>
                    <th>Requirement</th>
                    <th>Nama Task</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($tasks)): ?>

                    <tr>
                        <td colspan="7">
                            Belum ada data task.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($tasks as $i => $t): ?>

                        <?php
                        // Menentukan status berdasarkan progress
                        if ($t['progress'] === null) {
                            $displayStatus = 'Planning';
                            $displayProgress = '-';

                        } elseif ((int) $t['progress'] === 0) {
                            $displayStatus = 'Planning';
                            $displayProgress = '0%';

                        } elseif ((int) $t['progress'] === 100) {
                            $displayStatus = 'Completed';
                            $displayProgress = '100%';

                        } else {
                            $displayStatus = 'In Progress';
                            $displayProgress = (int) $t['progress'] . '%';
                        }
                        ?>

                        <tr>

                            <td>
                                <?= $i + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($t['no_task']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($t['nama_requirement'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($t['nama_task']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($displayStatus) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($displayProgress) ?>
                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        class="btn secondary small"
                                        href="edit.php?id=<?= urlencode($t['no_task']) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus task ini?')"
                                    >

                                        <input
                                            type="hidden"
                                            name="no_task"
                                            value="<?= htmlspecialchars($t['no_task']) ?>"
                                        >

                                        <button
                                            class="btn danger small"
                                            type="submit"
                                        >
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
