
<?php
require_once __DIR__ . "/config/database.php";

$database = new Database();
$db = $database->connect();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fadillah Store</title>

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
            padding: 20px 8%;
        }

        .container {
            max-width: 1100px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 45px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .welcome h1 {
            font-size: 32px;
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 9px 14px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 14px;
        }

        .footer {
            margin-top: 30px;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <strong>FADILLAH STORE</strong>
    </nav>

    <main class="container">
        <section class="welcome">

            <span class="status">
                Sistem berhasil terhubung
            </span>

            <h1>Selamat Datang di Fadillah Store</h1>

            <p>
                Sistem Manajemen Toko Baju Fadillah Store
                merupakan aplikasi berbasis web untuk membantu
                pengelolaan produk, stok, penjualan, dan laporan toko.
            </p>

            <p>
                Aplikasi sedang dalam tahap pengembangan.
            </p>

            <div class="footer">
                Capstone Project - Pemrograman Web 2
            </div>

        </section>
    </main>

</body>
</html>
