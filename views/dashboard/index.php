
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
            gap: 15px;
        }

        .navbar strong {
            letter-spacing: 1px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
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

        .logout-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #b91c1c;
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

            .welcome {
                padding: 25px;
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
                Kamu berhasil masuk ke sistem manajemen
                toko baju Fadillah Store.
            </p>

            <div class="info">
                <h3>Informasi Akun</h3>

                <p>
                    Nama:
                    <?= htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <p>
                    Username:
                    <?= htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") ?>
                </p>

                <p>
                    Hak akses:
                    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
                </p>
            </div>

            <p>
                Dashboard ini masih dalam tahap pengembangan.
                Fitur produk, kategori, stok, penjualan, dan laporan
                akan ditambahkan pada tahap berikutnya.
            </p>

        </section>

    </main>

</body>
</html>
