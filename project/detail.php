
<?php
require_once __DIR__ . '/../config/db.php';

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Mengambil informasi project
$stmt = $pdo->prepare("
    SELECT
        p.*,
        c.nama_perusahaan,
        c.contact_person,
        c.nomor_telepon,
        e.nama_employee,
        d.nama_department,
        r.nama_role
    FROM project p
    JOIN customer c
        ON p.id_customer = c.id_customer
    JOIN employee e
        ON p.id_employee = e.id_employee
    JOIN department d
        ON e.department_id = d.id_department
    JOIN role r
        ON e.id_role = r.id_role
    WHERE p.id_project = :id
");

$stmt->execute([':id' => $id]);
$project = $stmt->fetch();

if (!$project) {
    http_response_code(404);
    exit('Proyek tidak ditemukan.');
}

// Mengambil requirement project
$stmtRequirement = $pdo->prepare("
    SELECT
        no_requirement,
        nama_requirement,
        deskripsi
    FROM requirement
    WHERE id_project = :id
    ORDER BY no_requirement
");

$stmtRequirement->execute([':id' => $id]);
$requirements = $stmtRequirement->fetchAll();

// Mengambil task berdasarkan requirement project
$stmtTask = $pdo->prepare("
    SELECT
        t.no_task,
        t.nama_task,
        t.status,
        t.progress,
        t.no_requirement
    FROM task t
    JOIN requirement r
        ON t.no_requirement = r.no_requirement
    WHERE r.id_project = :id
    ORDER BY t.no_task
");

$stmtTask->execute([':id' => $id]);
$tasks = $stmtTask->fetchAll();

// Mengambil dokumen project
$stmtDocument = $pdo->prepare("
    SELECT
        no_document,
        jenis_document,
        tanggal_document
    FROM document
    WHERE id_project = :id
    ORDER BY no_document
");

$stmtDocument->execute([':id' => $id]);
$documents = $stmtDocument->fetchAll();

// Menghitung status project berdasarkan progress task
$totalTasks = count($tasks);
$completedTasks = 0;
$hasProgress = false;

foreach ($tasks as $task) {
    if ($task['progress'] !== null) {
        $progress = (int) $task['progress'];

        if ($progress === 100) {
            $completedTasks++;
        }

        if ($progress > 0) {
            $hasProgress = true;
        }
    }
}

if ($totalTasks > 0 && $completedTasks === $totalTasks) {
    $statusProject = 'Completed';
} elseif ($hasProgress) {
    $statusProject = 'In Progress';
} else {
    $statusProject = 'Planning';
}

// Memperbarui status project di database
$stmtUpdate = $pdo->prepare("
    UPDATE project
    SET status = :status
    WHERE id_project = :id
");

$stmtUpdate->execute([
    ':status' => $statusProject,
    ':id' => $id
]);

// Status project menggunakan istilah Fase 3
$statusTampilan = $statusProject;

// Menentukan status task berdasarkan progress
function taskStatusLabel($progress) {
    if ($progress === null) {
        return 'Planning';
    }

    $progress = (int) $progress;

    if ($progress >= 100) {
        return 'Completed';
    }

    if ($progress > 0) {
        return 'In Progress';
    }

    return 'Planning';
}

$pageTitle = 'Detail Proyek';

require __DIR__ . '/../layout/header.php';
?>

<section class="panel">

    <div class="actions" style="justify-content:space-between;align-items:center">

        <div>
            <h1>Detail Proyek</h1>
            <p class="muted">
                Informasi lengkap proyek <?= htmlspecialchars($project['id_project']) ?>
            </p>
        </div>

        <div class="actions">
            <a class="btn secondary" href="index.php">
                Kembali
            </a>

            <a
                class="btn"
                href="edit.php?id=<?= urlencode($project['id_project']) ?>"
            >
                Edit Proyek
            </a>
        </div>

    </div>

    <!-- INFORMASI PROJECT -->

    <h2>Informasi Proyek</h2>

    <div class="table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>ID Proyek</th>
                    <td><?= htmlspecialchars($project['id_project']) ?></td>
                </tr>

                <tr>
                    <th>Nama Proyek</th>
                    <td><?= htmlspecialchars($project['nama_project']) ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        <span class="status">
                            <?= htmlspecialchars($statusTampilan) ?>
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>Tanggal Mulai</th>
                    <td><?= htmlspecialchars($project['tanggal_mulai']) ?></td>
                </tr>

                <tr>
                    <th>Target Selesai</th>
                    <td>
                        <?= htmlspecialchars($project['target_selesai'] ?? '-') ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- INFORMASI CUSTOMER -->

    <h2 style="margin-top:30px">Informasi Customer</h2>

    <div class="table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>Nama Perusahaan</th>
                    <td><?= htmlspecialchars($project['nama_perusahaan']) ?></td>
                </tr>

                <tr>
                    <th>Contact Person</th>
                    <td><?= htmlspecialchars($project['contact_person']) ?></td>
                </tr>

                <tr>
                    <th>Nomor Telepon</th>
                    <td><?= htmlspecialchars($project['nomor_telepon'] ?? '-') ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- PENANGGUNG JAWAB -->

    <h2 style="margin-top:30px">Penanggung Jawab</h2>

    <div class="table-wrap">
        <table>
            <tbody>
                <tr>
                    <th>Nama Employee</th>
                    <td><?= htmlspecialchars($project['nama_employee']) ?></td>
                </tr>

                <tr>
                    <th>Department</th>
                    <td><?= htmlspecialchars($project['nama_department']) ?></td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td><?= htmlspecialchars($project['nama_role']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- REQUIREMENT -->

    <h2 style="margin-top:30px">Requirement Proyek</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No Requirement</th>
                    <th>Nama Requirement</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$requirements): ?>
                    <tr>
                        <td colspan="3" class="muted">
                            Belum ada requirement.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requirements as $req): ?>
                        <tr>
                            <td><?= htmlspecialchars($req['no_requirement']) ?></td>
                            <td><?= htmlspecialchars($req['nama_requirement']) ?></td>
                            <td><?= htmlspecialchars($req['deskripsi'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- TASK -->

    <h2 style="margin-top:30px">Task Proyek</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No Task</th>
                    <th>No Requirement</th>
                    <th>Nama Task</th>
                    <th>Status</th>
                    <th>Progress</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$tasks): ?>
                    <tr>
                        <td colspan="5" class="muted">
                            Belum ada task.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= htmlspecialchars($task['no_task']) ?></td>
                            <td><?= htmlspecialchars($task['no_requirement']) ?></td>
                            <td><?= htmlspecialchars($task['nama_task']) ?></td>
                            <td>
                                <?= htmlspecialchars(taskStatusLabel($task['progress'])) ?>
                            </td>
                            <td>
                                <?= $task['progress'] === null
                                    ? '-'
                                    : (int) $task['progress'] . '%' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- DOCUMENT -->

    <h2 style="margin-top:30px">Dokumen Proyek</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No Document</th>
                    <th>Jenis Document</th>
                    <th>Tanggal Document</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$documents): ?>
                    <tr>
                        <td colspan="3" class="muted">
                            Belum ada dokumen.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td><?= htmlspecialchars($doc['no_document']) ?></td>
                            <td><?= htmlspecialchars($doc['jenis_document']) ?></td>
                            <td><?= htmlspecialchars($doc['tanggal_document'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
