<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
verify_csrf();
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $pdo->prepare('SELECT id, username, password_hash, failed_attempts, locked_until FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();
$now = time();
if ($user && !empty($user['locked_until']) && strtotime($user['locked_until']) > $now) {
    $_SESSION['flash_error'] = 'บัญชีถูกระงับชั่วคราว กรุณารอสักครู่แล้วลองใหม่';
    header('Location: index.php'); exit;
}
if (!$user || !password_verify($password, $user['password_hash'])) {
    if ($user) {
        $attempts = (int)$user['failed_attempts'] + 1;
        if ($attempts >= 5) {
            $update = $pdo->prepare('UPDATE users SET failed_attempts = 0, locked_until = DATE_ADD(NOW(), INTERVAL 5 MINUTE) WHERE id = ?');
            $update->execute([$user['id']]);
            $_SESSION['flash_error'] = 'ใส่รหัสผ่านผิด 5 ครั้ง บัญชีถูกระงับ 5 นาที';
        } else {
            $update = $pdo->prepare('UPDATE users SET failed_attempts = ? WHERE id = ?');
            $update->execute([$attempts, $user['id']]);
            $_SESSION['flash_error'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง (ผิดได้อีก ' . (5-$attempts) . ' ครั้ง)';
        }
    } else {
        $_SESSION['flash_error'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
    header('Location: index.php'); exit;
}
$reset = $pdo->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
$reset->execute([$user['id']]);
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['username'] = $user['username'];
unset($_SESSION['csrf_token']);
header('Location: dashboard.php'); exit;
