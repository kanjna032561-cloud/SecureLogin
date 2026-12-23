<?php
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$token = csrf_token();
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ | Secure Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="auth-card">
  <div class="brand-icon">🔐</div>
  <p class="eyebrow">SECURE ACCOUNT</p>
  <h1>เข้าสู่ระบบ</h1>
  <p class="subtitle">กรอกชื่อผู้ใช้และรหัสผ่านเพื่อเข้าใช้งาน</p>
  <?php if ($error): ?><p class="message error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
    <label for="username">ชื่อผู้ใช้</label>
    <input id="username" name="username" type="text" autocomplete="username" required minlength="4" maxlength="20" placeholder="ชื่อผู้ใช้">
    <label for="password">รหัสผ่าน</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="รหัสผ่าน">
    <button type="submit" class="primary-btn">เข้าสู่ระบบ</button>
  </form>
  <p class="bottom-text">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
</main>
</body>
</html>
