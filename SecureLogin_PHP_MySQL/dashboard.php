
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login | Dashboard</title>
<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$username = e($_SESSION['username'] ?? 'สมาชิก');
$token = csrf_token();
?>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

    <div class="dashboard-layout">

        <!-- Sidebar -->
        <aside class="dashboard-sidebar">

            <div class="dashboard-logo">
                <div class="brand-icon">🔐</div>
                <div>
                    <h2>Secure<span>Login</span></h2>
                    <small>ACCOUNT SECURITY</small>
                </div>
            </div>

            <p class="sidebar-label">MENU</p>

            <nav class="sidebar-menu">
                <a href="#overview" class="sidebar-link active">
                    <span>▦</span> ภาพรวม
                </a>

                <a href="#account" class="sidebar-link">
                    <span>👤</span> ข้อมูลบัญชี
                </a>

                <a href="#security" class="sidebar-link">
                    <span>🛡️</span> ความปลอดภัย
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-status">
                    <span class="online-dot"></span>
                    ระบบกำลังทำงาน
                </div>

                <button id="logoutBtn" class="sidebar-logout">
                    ↪ ออกจากระบบ
                </button>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">

            <header class="dashboard-topbar">
                <div>
                    <p class="eyebrow">PRIVATE DASHBOARD</p>
                    <h1>ภาพรวมระบบ</h1>
                    <p class="dashboard-subtitle">
                        ยินดีต้อนรับกลับเข้าสู่ระบบ Secure Login
                    </p>
                </div>

                <div class="profile-chip">
                    <div class="profile-avatar">👤</div>
                    <div>
                        <strong><?= $username ?></strong>
                        <small>สมาชิก</small>
                    </div>
                </div>
            </header>

            <!-- Overview -->
            <section id="overview">

                <div class="section-heading">
                    <div>
                        <h2>Overview</h2>
                        <p>ภาพรวมสถานะบัญชีของคุณ</p>
                    </div>

                    <span class="live-badge">
                        <span class="online-dot"></span>
                        ONLINE
                    </span>
                </div>

                <div class="dashboard-cards">

                    <div class="dashboard-card">
                        <div class="card-icon">👤</div>
                        <p>ACCOUNT</p>
                        <h3>บัญชีผู้ใช้</h3>
                        <span>บัญชีของคุณกำลังใช้งาน</span>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-icon">🛡️</div>
                        <p>SECURITY</p>
                        <h3>ระบบความปลอดภัย</h3>
                        <span>เปิดใช้งานการตรวจสอบ Session</span>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-icon">🔑</div>
                        <p>AUTHENTICATION</p>
                        <h3>การเข้าสู่ระบบ</h3>
                        <span>ยืนยันตัวตนสำเร็จ</span>
                    </div>

                </div>
            </section>

            <!-- Account and Security -->
            <section class="dashboard-content-grid">

                <!-- Account -->
                <div id="account" class="dashboard-panel">

                    <div class="panel-heading">
                        <div>
                            <h2>ข้อมูลบัญชี</h2>
                            <p>Account Information</p>
                        </div>
                        <span>👤</span>
                    </div>

                    <div class="account-info">

                        <div class="info-row">
                            <span>ชื่อผู้ใช้</span>
                            <strong><?= $username ?></strong>
                        </div>

                        <div class="info-row">
                            <span>ประเภทบัญชี</span>
                            <strong>สมาชิกทั่วไป</strong>
                        </div>

                        <div class="info-row">
                            <span>สถานะบัญชี</span>
                            <strong class="text-online">● ใช้งานอยู่</strong>
                        </div>

                    </div>
                </div>

                <!-- Security -->
                <div id="security" class="dashboard-panel">

                    <div class="panel-heading">
                        <div>
                            <h2>ความปลอดภัย</h2>
                            <p>Security Status</p>
                        </div>
                        <span>🔒</span>
                    </div>

                    <div class="security-item">
                        <span class="security-check">✓</span>
                        <div>
                            <strong>รหัสผ่าน</strong>
                            <small>จัดเก็บด้วยการเข้ารหัส Hash</small>
                        </div>
                    </div>

                    <div class="security-item">
                        <span class="security-check">✓</span>
                        <div>
                            <strong>Session Protection</strong>
                            <small>ตรวจสอบสถานะการเข้าสู่ระบบ</small>
                        </div>
                    </div>

                    <div class="security-item">
                        <span class="security-check">✓</span>
                        <div>
                            <strong>CSRF Protection</strong>
                            <small>ตรวจสอบคำขอจากเว็บไซต์</small>
                        </div>
                    </div>

                </div>

            </section>

            <div class="dashboard-footer">
                <p>SECURE LOGIN SYSTEM</p>
                <span>Protected Account • Private Access</span>
            </div>

            <p id="message" class="message"></p>

        </main>
    </div>

    <script>
const csrfToken = "<?= e($token) ?>";
document.getElementById("logoutBtn").addEventListener("click", async () => {
    const response = await fetch("logout.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": csrfToken
        },
        body: new URLSearchParams({ csrf_token: csrfToken })
    });
    if (response.ok) {
        window.location.href = "index.php";
    } else {
        document.getElementById("message").textContent =
            "ไม่สามารถออกจากระบบได้ กรุณาลองใหม่";
    }
});
</script>

</body>
</html>
