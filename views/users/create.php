
<?php

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user = $_SESSION['user'];

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - Fadillah Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f6f8;
            color: #263244;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #17243a;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 35px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #e5edf6;
            color: #17243a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .brand h2 {
            color: white;
            font-size: 15px;
            letter-spacing: 1px;
        }

        .brand p {
            color: #91a1b6;
            font-size: 11px;
            margin-top: 4px;
        }

        .menu-title {
            color: #91a1b6;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            color: #bdc9d8;
            text-decoration: none;
            font-size: 13px;
            border-radius: 7px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #344760;
            color: white;
        }

        .nav-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-form button {
            width: 100%;
            border: none;
            background: transparent;
            color: #bdc9d8;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 13px;
            cursor: pointer;
            font-size: 13px;
            border-radius: 7px;
        }

        .logout-form button:hover {
            background: #344760;
            color: white;
        }

        .logout-form svg {
            width: 18px;
            height: 18px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e9edf2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 600;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: #e5edf6;
            color: #17243a;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .content {
            padding: 30px 35px;
            max-width: 1100px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #7c8796;
            font-size: 13px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8994a3;
            margin-bottom: 18px;
        }

        .breadcrumb a {
            color: #526984;
            text-decoration: none;
        }

        .form-card {
            background: white;
            border: 1px solid #e9edf2;
            border-radius: 10px;
            padding: 28px;
            max-width: 750px;
        }

        .form-card h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .form-description {
            font-size: 12px;
            color: #8994a3;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 43px;
            border: 1px solid #dce2e9;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 13px;
            color: #263244;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #526984;
            box-shadow: 0 0 0 3px rgba(82, 105, 132, .10);
        }

        .form-group small {
            display: block;
            color: #8994a3;
            font-size: 11px;
            margin-top: 7px;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #f3cccc;
            color: #a33b3b;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            padding-left: 18px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #edf0f4;
            padding-top: 22px;
            margin-top: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-secondary {
            background: #edf0f4;
            color: #526071;
        }

        .btn-primary {
            background: #17243a;
            color: white;
        }

        .btn-primary:hover {
            background: #293d59;
        }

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
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 60px;
                padding: 0 15px;
            }

            .content {
                padding: 22px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">F</div>
        <div>
            <h2>FADILLAH STORE</h2>
            <p>Management System</p>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav>
        <a href="index.php?page=dashboard" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
        </a>

        <a href="index.php?page=categories" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="8" height="8" rx="1"/>
                <rect x="13" y="3" width="8" height="8" rx="1"/>
                <rect x="3" y="13" width="8" height="8" rx="1"/>
                <rect x="13" y="13" width="8" height="8" rx="1"/>
            </svg>
            Kategori
        </a>

        <a href="index.php?page=products" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 7l8-4 8 4v10l-8 4-8-4z"/>
                <path d="M4 7l8 4 8-4M12 11v10"/>
            </svg>
            Produk
        </a>

        <a href="index.php?page=sales" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3h2l2.5 12h11L21 7H6"/>
                <circle cx="9" cy="19" r="1"/>
                <circle cx="18" cy="19" r="1"/>
            </svg>
            Penjualan
        </a>

        <a href="index.php?page=stock" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3v18M3 12h18"/>
                <rect x="4" y="4" width="16" height="16" rx="2"/>
            </svg>
            Stok
        </a>

        <a href="index.php?page=reports" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19V5M4 19h17"/>
                <path d="M8 15l4-4 3 3 5-7"/>
            </svg>
            Laporan
        </a>

        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <a href="index.php?page=users" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="8" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M16 4.5a4 4 0 0 1 0 7.5"/>
                    <path d="M18 14a5 5 0 0 1 3 4.5V21"/>
                </svg>
                Pengguna
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-bottom">
        <form action="index.php?page=logout" method="POST" class="logout-form">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <button type="submit">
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

<main class="main">

    <header class="topbar">
        <div class="topbar-title">Manajemen Pengguna</div>

        <div class="profile">
            <div class="avatar">
                <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
            </div>
            <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
        </div>
    </header>

    <section class="content">

        <div class="breadcrumb">
            <a href="index.php?page=users">Pengguna</a> / Tambah Pengguna
        </div>

        <div class="page-heading">
            <h1>Tambah Pengguna</h1>
            <p>Tambahkan akun admin atau kasir baru ke sistem Fadillah Store.</p>
        </div>

        <div class="form-card">

            <h3>Informasi Pengguna</h3>
            <p class="form-description">
                Lengkapi informasi berikut untuk membuat akun pengguna baru.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="index.php?page=users&action=store" method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Masukkan nama lengkap"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Contoh: kasir01"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            maxlength="100"
                        >
                        <small>Email boleh dikosongkan.</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                        <small>Password minimal 8 karakter.</small>
                    </div>

                    <div class="form-group">
                        <label for="role">Hak Akses</label>
                        <select id="role" name="role" required>
                            <option value="">Pilih hak akses</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Kasir / Staff</option>
                        </select>
                        <small>Admin dapat mengelola pengguna dan seluruh fitur.</small>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="index.php?page=users" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pengguna
                    </button>
                </div>

            </form>

        </div>

    </section>

</main>

</body>
</html>
