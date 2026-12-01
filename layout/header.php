
<?php
$pageTitle = $pageTitle ?? 'BOON | Project Desk';

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

function menuActive($path, $currentPath) {
    return $currentPath === $path ||
           strpos($currentPath, rtrim($path, '/') . '/') === 0
           ? 'active'
           : '';
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <style>
        :root {
            --navy: #304d9a;
            --navy-dark: #263f83;
            --blue: #4968c7;
            --blue-hover: #3d59ae;
            --light-blue: #edf2ff;
            --ink: #26364d;
            --muted: #7b8798;
            --line: #e7ebf2;
            --bg: #f4f6fb;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            font: 14px/1.6 Arial, sans-serif;
            color: var(--ink);
        }

        /* HEADER */

        .top-header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                120deg,
                #354f9b 0%,
                #4969b8 55%,
                #5878ce 100%
            );
            color: white;
            padding: 20px 25px 19px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(36, 59, 112, .16);
        }

        .top-header::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            top: -180px;
            left: 8%;
        }

        .top-header::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            bottom: -245px;
            right: 8%;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: inline-block;
            color: white;
            text-decoration: none;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: .4px;
            line-height: 1.3;
        }

        .brand:hover {
            color: #eef3ff;
        }

        .brand-subtitle {
            position: relative;
            z-index: 1;
            color: #e0e8ff;
            font-size: 12px;
            letter-spacing: .3px;
            margin-top: 4px;
        }

        /* NAVIGASI */

        .nav-container {
            max-width: 1250px;
            margin: 16px auto 0;
            padding: 0 20px;
        }

        .nav-box {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 9px 12px;
            box-shadow: 0 3px 12px rgba(36, 59, 112, .045);
        }

        .nav {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .nav a {
            display: inline-block;
            color: #526176;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            padding: 10px 14px;
            border-radius: 8px;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .nav a:hover {
            background: var(--light-blue);
            color: var(--blue);
            transform: translateY(-1px);
        }

        .nav a.active {
            background: var(--blue);
            color: white;
            box-shadow: 0 3px 7px rgba(73, 104, 199, .2);
        }

        /* AREA KONTEN */

        main {
            max-width: 1250px;
            min-height: 70vh;
            margin: 20px auto 30px;
            padding: 0 20px;
        }

        /* PANEL */

        .panel {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(23, 43, 77, .03);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 25px;
            color: var(--navy);
        }

        h2, h3 {
            color: var(--navy);
        }

        p.muted, .muted {
            color: var(--muted);
        }

        /* TOMBOL */

        .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 7px;
            padding: 9px 15px;
            background: var(--blue);
            color: white;
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: var(--blue-hover);
        }

        .btn.secondary {
            background: var(--light-blue);
            color: var(--navy);
        }

        .btn.danger {
            background: #c43d4b;
        }

        .btn.small {
            padding: 6px 10px;
            font-size: 12px;
        }

        /* TABEL */

        .table-wrap {
            overflow-x: auto;
            background: white;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
        }

        th {
            font-size: 11px;
            text-transform: uppercase;
            color: #526176;
            letter-spacing: .04em;
            background: #f1f4f9;
        }

        tr:hover td {
            background: #fafcff;
        }

        /* FORM */

        label {
            display: block;
            font-weight: 700;
            margin: 15px 0 6px;
            color: var(--ink);
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d5deea;
            border-radius: 7px;
            font: inherit;
            background: white;
            color: var(--ink);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(57, 118, 211, .12);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 18px;
        }

        .form-actions {
            margin-top: 22px;
            display: flex;
            gap: 10px;
        }

        /* ALERT DAN STATUS */

        .alert {
            padding: 12px 15px;
            background: #fff5e8;
            border: 1px solid #ffdda9;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--light-blue);
            color: #285eaf;
            font-size: 12px;
        }

        /* FOOTER */

        footer {
            text-align: center;
            color: var(--muted);
            padding: 24px;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 650px) {
            .top-header {
                padding: 17px 15px;
            }

            .brand {
                font-size: 21px;
            }

            .nav-container {
                padding: 0 12px;
            }

            .nav-box {
                overflow-x: auto;
            }

            .nav {
                flex-wrap: nowrap;
                justify-content: flex-start;
                width: max-content;
            }

            main {
                margin: 16px auto 25px;
                padding: 0 12px;
            }

            .panel {
                padding: 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="top-header">
    <a class="brand" href="/project/index.php">
        BOON Project Desk
    </a>

    <div class="brand-subtitle">
        Project Management System
    </div>
</div>

<!-- MENU NAVIGASI -->
<div class="nav-container">
    <div class="nav-box">
        <nav class="nav">

            <a href="/customer/index.php"
               class="<?= menuActive('/customer/index.php', $currentPath) ?>">
                Customer
            </a>

            <a href="/employee/index.php"
               class="<?= menuActive('/employee/index.php', $currentPath) ?>">
                Employee
            </a>

            <a href="/department/index.php"
               class="<?= menuActive('/department/index.php', $currentPath) ?>">
                Department
            </a>

            <a href="/role/index.php"
               class="<?= menuActive('/role/index.php', $currentPath) ?>">
                Role
            </a>

            <a href="/project/index.php"
               class="<?= menuActive('/project/index.php', $currentPath) ?>">
                Project
            </a>

            <a href="/requirement/index.php"
               class="<?= menuActive('/requirement/index.php', $currentPath) ?>">
                Requirement
            </a>

            <a href="/task/index.php"
               class="<?= menuActive('/task/index.php', $currentPath) ?>">
                Task
            </a>

            <a href="/document/index.php"
               class="<?= menuActive('/document/index.php', $currentPath) ?>">
                Document
            </a>

        </nav>
    </div>
</div>

<main>
