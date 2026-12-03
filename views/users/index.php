
<?php

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user = $_SESSION['user'];
$users = $users ?? [];

$success = $_SESSION['success'] ?? '';
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['success'], $_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Pengguna - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #263244;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #17243a;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 22px;
            border-bottom: 1px solid #34445a;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: #e5edf6;
            color: #17243a;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 21px;
            height: 21px;
        }

        .brand-name {
            color: white;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            color: #91a1b6;
            font-size: 10px;
            margin-top: 4px;
        }

        .menu-title {
            color: #91a1b6;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 28px 12px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            color: #bdc9d8;
            text-decoration: none;
            font-size: 14px;
            border-radius: 7px;
            transition: .2s;
        }

        .nav-link:hover {
            background: #263951;
            color: white;
        }

        .nav-link.active {
            background: #344760;
            color: white;
            font-weight: bold;
        }

        .nav-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #34445a;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #e3b8b8;
            padding: 12px;
            font-size: 14px;
            text-decoration: none;
            border-radius: 7px;
        }

        .logout-link:hover {
            background: #263951;
        }

        .logout-link svg {
            width: 18px;
            height: 18px;
        }

        /* MAIN */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e9ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .page-title {
            font-size: 15px;
            font-weight: bold;
        }

        .account {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .account-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e8edf4;
            color: #344760;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
        }

        .account-name {
            font-size: 13px;
            font-weight: bold;
        }

        .account-role {
            font-size: 11px;
            color: #7b8798;
            margin-top: 3px;
        }

        /* CONTENT */

        .content {
            padding: 30px 35px;
            max-width: 1450px;
            margin: auto;
        }

        .breadcrumb {
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .heading h1 {
            margin: 0;
            font-size: 22px;
        }

        .heading p {
            margin: 8px 0 0;
            color: #7b8798;
            font-size: 13px;
        }

        /* BUTTON */

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .2s;
        }

        .button-primary {
            background: #344760;
            color: white;
        }

        .button-primary:hover {
            background: #263951;
        }

        .button-edit {
            background: #eef2f7;
            color: #344760;
            border-color: #e1e6ed;
        }

        .button-edit:hover {
            background: #e1e8f0;
        }

        .button-toggle {
            background: #fbecec;
            color: #b43d3d;
            border-color: #f2dada;
        }

        .button-activate {
            background: #e9f5ed;
            color: #267344;
            border-color: #d5eadc;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #e9f5ed;
            color: #267344;
            border: 1px solid #d5eadc;
        }

        .alert-error {
            background: #fbecec;
            color: #b43d3d;
            border: 1px solid #f2dada;
        }

        /* PANEL */

        .panel {
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 9px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 22px;
            border-bottom: 1px solid #edf0f4;
        }

        .panel-title {
            font-size: 14px;
            font-weight: bold;
        }

        .panel-description {
            font-size: 12px;
            color: #8490a0;
            margin-top: 5px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #f8f9fb;
        }

        th {
            color: #7b8798;
            font-size: 11px;
            font-weight: bold;
            text-align: left;
            padding: 14px 16px;
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            font-size: 12px;
            color: #526176;
            border-top: 1px solid #edf0f4;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .user-name {
            color: #263244;
            font-weight: bold;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: #e8edf4;
            color: #344760;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 9px;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-admin {
            background: #e9edf7;
            color: #405a87;
        }

        .badge-staff {
            background: #eef2f5;
            color: #526176;
        }

        .badge-active {
            background: #e9f5ed;
            color: #267344;
        }

        .badge-inactive {
            background: #fbecec;
            color: #b43d3d;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .actions button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #8490a0;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 16px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-title {
                padding-top: 17px;
            }

            .nav-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 60px;
                padding: 0 18px;
            }

            .content {
                padding: 22px 15px;
            }

            .heading h1 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l2-6h14l2 6"/>
                <path d="M4 9v12h16V9"/>
                <path d="M3 9h18"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </div>

        <div>
            <div class="brand-name">FADILLAH STORE</div>
            <div class="brand-subtitle">Management System</div>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
            </svg>
            Dashboard
        </a>

        <a href="index.php?page=categories" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 13V4H4v16h9"/>
                <path d="M4 4l9 9"/>
                <circle cx="8.5" cy="8.5" r="1"/>
            </svg>
            Kategori
        </a>

        <a href="index.php?page=products" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/>
                <path d="M3.3 7.5L12 12l8.7-4.5"/>
                <path d="M12 22V12"/>
            </svg>
            Produk
        </a>

        <a href="index.php?page=sales" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="20" r="1"/>
                <circle cx="19" cy="20" r="1"/>
                <path d="M2 3h2l2.5 12h13l2-9H5"/>
            </svg>
            Penjualan
        </a>

        <a href="index.php?page=stock" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/>
                <path d="M3.3 7.5L12 12l8.7-4.5"/>
                <path d="M12 22V12"/>
            </svg>
            Stok
        </a>

        <a href="index.php?page=reports" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3v18h18"/>
                <path d="M8 16v-5"/>
                <path d="M13 16V7"/>
                <path d="M18 16v-8"/>
            </svg>
            Laporan
        </a>

        <a href="index.php?page=users" class="nav-link active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="8" r="4"/>
                <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                <path d="M16 4.5a4 4 0 0 1 0 7.5"/>
                <path d="M18 14a5 5 0 0 1 3 4.5V21"/>
            </svg>
            Pengguna
        </a>

    </nav>

    <div class="sidebar-bottom">

        <form action="index.php?page=logout" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit" class="logout-link"
                    style="width:100%; border:0; background:transparent; cursor:pointer; text-align:left;">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                </svg>

                Logout
            </button>

        </form>

    </div>

</aside>

<!-- MAIN -->

<main class="main">

    <header class="topbar">

        <div class="page-title">Manajemen Pengguna</div>

        <div class="account">

            <div class="account-avatar">
                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
            </div>

            <div>
                <div class="account-name">
                    <?= htmlspecialchars($user['name'] ?? 'Pengguna') ?>
                </div>

                <div class="account-role">
                    <?= htmlspecialchars($user['role'] ?? 'Administrator') ?>
                </div>
            </div>

        </div>

    </header>

    <section class="content">

        <div class="breadcrumb">
            Halaman Utama / Manajemen Pengguna
        </div>

        <div class="heading">

            <div>
                <h1>Manajemen Pengguna</h1>
                <p>Kelola akun admin dan kasir Fadillah Store.</p>
            </div>

            <a href="index.php?page=users&action=create"
               class="button button-primary">
                + Tambah Pengguna
            </a>

        </div>

        <!-- NOTIFIKASI -->

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($errors)): ?>

            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <!-- DATA PENGGUNA -->

        <section class="panel">

            <div class="panel-header">

                <div class="panel-title">Daftar Akun Pengguna</div>

                <div class="panel-description">
                    Daftar akun yang terdaftar dalam sistem Fadillah Store.
                </div>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($users)): ?>

                            <?php foreach ($users as $index => $row): ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <span class="user-avatar">
                                            <?= strtoupper(substr($row['name'], 0, 1)) ?>
                                        </span>

                                        <span class="user-name">
                                            <?= htmlspecialchars($row['name']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['username']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['email'] ?? '-') ?>
                                    </td>

                                    <td>

                                        <?php if ($row['role'] === 'admin'): ?>

                                            <span class="badge badge-admin">
                                                ADMIN
                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-staff">
                                                KASIR
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <?php if ((int)$row['is_active'] === 1): ?>

                                            <span class="badge badge-active">
                                                AKTIF
                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-inactive">
                                                NONAKTIF
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a href="index.php?page=users&action=edit&id=<?= (int)$row['id'] ?>"
                                               class="button button-edit">
                                                Edit
                                            </a>

                                            <form action="index.php?page=users&action=toggle&id=<?= (int)$row['id'] ?>"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin mengubah status akun ini?');">

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                                <button type="submit"
                                                        class="button <?= (int)$row['is_active'] === 1 ? 'button-toggle' : 'button-activate' ?>"
                                                        <?= (int)$row['id'] === (int)$user['id'] ? 'disabled title="Tidak dapat menonaktifkan akun sendiri"' : '' ?>>

                                                    <?= (int)$row['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        Belum ada data pengguna.
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </section>

</main>

</body>
</html>
