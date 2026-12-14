<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$db   = 'jejakgear';
$user = 'root';
$pass = ''; // Sesuaikan jika MySQL Anda memakai password

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database jejakgear sudah di-import. Detail: ' . htmlspecialchars($e->getMessage()));
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function rupiah($value): string {
    return 'Rp' . number_format((float)$value, 0, ',', '.');
}
function user_id(): ?int {
    return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
}
function require_login(): void {
    if (!user_id()) {
        header('Location: login.php');
        exit;
    }
}
function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}
function set_flash(string $message): void {
    $_SESSION['flash'] = $message;
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="alert">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
