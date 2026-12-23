<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirmPassword'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
        $error = 'ชื่อผู้ใช้ต้องมี 4–20 ตัวอักษร a-z, 0-9 หรือ _';
    } elseif (strlen($password) < 10) {
        $error = 'รหัสผ่านต้องมีอย่างน้อย 10 ตัวอักษร';
    } elseif ($password !== $confirm) {
        $error = 'รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            $insert->execute([$username, $hash]);
            $_SESSION['flash_success'] = 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ';
            header('Location: index.php');
            exit;
        }
    }
}
$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="th"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สมัครสมาชิก | Secure Login</title><link rel="stylesheet" href="style.css">
</head><body>
<main class="auth-card">
<div class="brand-icon">✨</div><p class="eyebrow">CREATE ACCOUNT</p>
<h1>สมัครสมาชิก</h1><p class="subtitle">สร้างบัญชีเพื่อเริ่มต้นใช้งาน</p>
<?php if ($error): ?><p class="message error"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="register.php">
<input type="hidden" name="csrf_token" value="<?= e($token) ?>">
<label for="username">ชื่อผู้ใช้</label>
<input type="text" id="username" name="username" autocomplete="username" minlength="4" maxlength="20" required placeholder="4–20 ตัวอักษร a-z, 0-9, _">
<label for="password">รหัสผ่าน</label>
<input type="password" id="password" name="password" autocomplete="new-password" minlength="10" required placeholder="อย่างน้อย 10 ตัวอักษร">
<label for="confirmPassword">ยืนยันรหัสผ่าน</label>
<input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" minlength="10" required placeholder="กรอกรหัสผ่านอีกครั้ง">
<button type="submit" class="primary-btn">สร้างบัญชี</button>
</form>
<p class="bottom-text">มีบัญชีแล้ว? <a href="index.php">เข้าสู่ระบบ</a></p>
</main></body></html>
