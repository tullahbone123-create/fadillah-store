
<?php

if (!isset($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

$user = $_SESSION["user"];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Fadillah Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: #0f172a;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar strong {
            letter-spacing: 1px;
        }

        .logout-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .role {
            display: inline-block;
            padding: 7px 12px;
            background: #e0e7ff;
            color: #3730a3;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .menu-title {
            margin-bottom: 15px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .menu-card {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-decoration: none;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            transition: 0.2s;
        }

        .menu-card:hover {
            border-color: #4f46e5;
            transform: translateY(-3px);
        }

        .menu-card h3 {
            margin-top: 0;
            color: #3730a3;
        }

        .menu-card p {
            margin-bottom: 0;
            color: #64748b;
            font-size: 14px;
        }

        .info {
            margin-top: 25px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 10px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">

        <strong>FADILLAH STORE</strong>

        <form method="POST" action="index.php?page=logout">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>"
            >

            <button class="logout-button" type="submit">
                Logout
            </button>

        </form>

    </nav>

    <main class="container">

        <section class="welcome">

            <span class="role">
                <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
            </span>

            <h1>
                Selamat datang,
                <?= htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8") ?>!
            </h1>

            <p>
                Selamat bekerja di Sistem Manajemen Toko Baju Fadillah Store.
            </p>

            <div class="info">

                <h3>Informasi Akun</h3>

                <p>Nama: <?= htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8") ?></p>

                <p>Username: <?= htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") ?></p>

                <p>Hak akses: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>

            </div>

        </section>

        <h2 class="menu-title">Menu Utama</h2>

        <section class="menu-grid">

            <a href="index.php?page=dashboard" class="menu-card">
                <h3>Dashboard</h3>
                <p>Halaman utama sistem manajemen toko.</p>
            </a>

            <a href="index.php?page=categories" class="menu-card">
                <h3>Kategori</h3>
                <p>Kelola kategori produk toko.</p>
            </a>

            <a href="index.php?page=products" class="menu-card">
                <h3>Produk</h3>
                <p>Kelola data dan informasi produk.</p>
            </a>

        </section>

    </main>

</body>
</html>
