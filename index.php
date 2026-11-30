
<?php

// Memulai session
session_start();

// Memanggil koneksi database
require_once __DIR__ . "/config/database.php";

// Memanggil controller login
require_once __DIR__ . "/controllers/AuthController.php";

// Membuat koneksi database
$database = new Database();
$db = $database->connect();

// Membuat objek controller
$auth = new AuthController($db);

// Menentukan halaman
$page = $_GET["page"] ?? "login";

// Mengatur halaman berdasarkan permintaan
switch ($page) {

    case "login":
        $auth->login();
        break;

    case "logout":
        $auth->logout();
        break;

    case "dashboard":

        // Periksa apakah pengguna sudah login
        if (!isset($_SESSION["user"])) {
            header("Location: index.php?page=login");
            exit;
        }

        require __DIR__ . "/views/dashboard/index.php";
        break;

    default:
        http_response_code(404);
        echo "Halaman tidak ditemukan.";
        break;
}
