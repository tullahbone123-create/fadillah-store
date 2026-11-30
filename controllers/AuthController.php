
<?php

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private User $user;

    public function __construct(PDO $db)
    {
        $this->user = new User($db);
    }

    // Menampilkan halaman login dan memproses login
    public function login(): void
    {
        if (isset($_SESSION["user"])) {
            header("Location: index.php?page=dashboard");
            exit;
        }

        $error = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";
            $csrfToken = $_POST["csrf_token"] ?? "";

            if (
                !isset($_SESSION["csrf_token"]) ||
                !hash_equals($_SESSION["csrf_token"], $csrfToken)
            ) {
                $error = "Permintaan tidak valid. Silakan coba lagi.";

            } elseif ($username === "" || $password === "") {
                $error = "Username dan password wajib diisi.";

            } else {
                $account = $this->user->findByUsername($username);

                if (
                    $account &&
                    password_verify($password, $account["password"])
                ) {
                    session_regenerate_id(true);

                    $_SESSION["user"] = [
                        "id" => $account["id"],
                        "name" => $account["name"],
                        "username" => $account["username"],
                        "role" => $account["role"]
                    ];

                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                    header("Location: index.php?page=dashboard");
                    exit;

                } else {
                    $error = "Username atau password salah.";
                }
            }
        }

        require __DIR__ . "/../views/auth/login.php";
    }

    // Proses logout
    public function logout(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Metode tidak diizinkan.");
        }

        $csrfToken = $_POST["csrf_token"] ?? "";

        if (
            !isset($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $csrfToken)
        ) {
            http_response_code(403);
            exit("Permintaan tidak valid.");
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        header("Location: index.php?page=login");
        exit;
    }
}
