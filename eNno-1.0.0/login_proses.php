<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'koneksi.php';

// Validasi CSRF Token
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Token keamanan tidak valid!";
        header('Location: login.php');
        exit;
    }

    $username = htmlspecialchars(strtolower(trim($_POST['username'])));
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']) ? true : false;

    try {
        // Persiapkan statement dengan prepared statement untuk keamanan
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(username) = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Bersihkan session lama
                session_regenerate_id(true); // Penting untuk keamanan session
                session_unset();
                
                // Set session baru
                $_SESSION = [
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role' => strtolower($user['role']),
                    'loggedin' => true,
                    'last_login' => time()
                ];
                
                // Set cookie remember me jika dicentang
                if ($remember) {
                    $cookie_value = base64_encode($user['username'] . '|' . bin2hex(random_bytes(16)));
                    setcookie('remember_token', $cookie_value, time() + (86400 * 30), "/", "", true, true); // 30 hari, secure & httponly
                    
                    // Simpan token di database untuk validasi
                    $updateStmt = $pdo->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
                    $updateStmt->execute([':token' => password_hash($cookie_value, PASSWORD_DEFAULT), ':id' => $user['id']]);
                } else {
                    // Hapus cookie jika ada
                    setcookie('remember_token', '', time() - 3600, "/");
                }
                
                // Debug: tampilkan role sebelum redirect
                error_log("=== DEBUG ===");
                error_log("User ID: " . $user['id']);
                error_log("Username: " . $user['username']);
                error_log("Role from DB: " . $user['role']);
                error_log("Role in session: " . strtolower($user['role']));
                error_log("=============");
                
                // Redirect berdasarkan role
                switch ($_SESSION['role'] = strtolower($user['role'])) {
                    case 'admin':
                        header('Location: index.php?page=admin'); // Gunakan file khusus admin
                        exit;
                    case 'kasir':
                        header('Location: indexx.php?page=kasir');
                        exit;
                    default:
                        $_SESSION['error'] = "Role tidak valid!";
                        header('Location: login.php');
                        exit;
                }
            } else {
                // Password salah
                $_SESSION['error'] = "Username atau password salah!";
                header('Location: login.php');
                exit;
            }
        } else {
            // User tidak ditemukan
            $_SESSION['error'] = "Username atau password salah!";
            header('Location: login.php');
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem. Silakan coba lagi nanti.";
        error_log("Database error: " . $e->getMessage());
        header('Location: login.php');
        exit;
    }
} else {
    // Jika bukan metode POST
    $_SESSION['error'] = "Metode request tidak valid!";
    header('Location: login.php');
    exit;
}
?>