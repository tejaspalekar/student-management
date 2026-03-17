<?php
session_start();

// ── DB CONNECTION ─────────────────────────────────────────────────────────────
$host = 'localhost';
$user = 'root';
$pass = '';          // XAMPP default = blank
$db   = 'student_mgmt';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    $db_error = "Cannot connect to MySQL: " . $conn->connect_error;
} else {
    $conn->set_charset("utf8mb4");
    $db_error = null;
}

// If already logged in
if (!$db_error && isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

// ── LOGIN LOGIC ───────────────────────────────────────────────────────────────
$error = '';

if (!$db_error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        // Check if admins table exists
        $check = $conn->query("SHOW TABLES LIKE 'admins'");
        if ($check->num_rows === 0) {
            $error = 'Database not set up. Please import setup.sql in phpMyAdmin first.';
        } else {
            $stmt = $conn->prepare("SELECT id, username, password, full_name FROM admins WHERE username = ?");

            if (!$stmt) {
                $error = 'Query error: ' . $conn->error;
            } else {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $admin = $result->fetch_assoc();

                    if (password_verify($password, $admin['password'])) {
                        $_SESSION['admin_id']       = $admin['id'];
                        $_SESSION['admin_name']     = $admin['full_name'];
                        $_SESSION['admin_username'] = $admin['username'];
                        header('Location: dashboard.php');
                        exit();
                    } else {
                        $error = 'Invalid username or password.';
                    }
                } else {
                    $error = 'Invalid username or password.';
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — StudentMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
:root{--ink:#0a0a0f;--ink2:#1a1a2e;--gold:#f5c842;--gold2:#e8b930;--cream:#faf8f0;--muted:#6b7280;--border:#e5e0d0;--red:#e74c3c;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);min-height:100vh;display:flex;overflow:hidden;}
.left-panel{width:55%;background:var(--ink2);position:relative;display:flex;flex-direction:column;justify-content:center;padding:60px;overflow:hidden;}
.left-panel::before{content:'';position:absolute;top:-120px;right:-120px;width:500px;height:500px;background:var(--gold);border-radius:50%;opacity:.07;}
.left-panel::after{content:'';position:absolute;bottom:-80px;left:-80px;width:350px;height:350px;background:var(--gold);border-radius:50%;opacity:.05;}
.brand{display:flex;align-items:center;gap:14px;margin-bottom:60px;}
.brand-icon{width:52px;height:52px;background:var(--gold);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--ink);}
.brand-name{font-family:'Syne',sans-serif;font-size:24px;font-weight:800;color:#fff;letter-spacing:-.5px;}
.brand-name span{color:var(--gold);}
.hero-title{font-family:'Syne',sans-serif;font-size:52px;font-weight:800;color:#fff;line-height:1.05;letter-spacing:-2px;margin-bottom:24px;}
.hero-title span{color:var(--gold);display:block;}
.hero-sub{color:#8899aa;font-size:16px;line-height:1.7;max-width:380px;margin-bottom:50px;}
.features{display:flex;flex-direction:column;gap:18px;}
.feature-item{display:flex;align-items:center;gap:16px;}
.feature-dot{width:36px;height:36px;background:rgba(245,200,66,.12);border:1px solid rgba(245,200,66,.3);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:14px;flex-shrink:0;}
.feature-text{color:#aabbcc;font-size:14px;}
.right-panel{width:45%;display:flex;align-items:center;justify-content:center;padding:60px 50px;background:var(--cream);}
.login-card{width:100%;max-width:400px;}
.login-header{margin-bottom:40px;}
.login-header h2{font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:var(--ink);letter-spacing:-1px;margin-bottom:8px;}
.login-header p{color:var(--muted);font-size:15px;}
.error-box{background:#fff0ef;border:1px solid #ffd5d2;border-left:3px solid var(--red);border-radius:10px;padding:14px 16px;color:var(--red);font-size:14px;margin-bottom:24px;display:flex;align-items:flex-start;gap:10px;}
.error-box i{margin-top:2px;flex-shrink:0;}
.db-error{background:#fff3cd;border:1px solid #ffc107;border-left:3px solid #ff9800;border-radius:10px;padding:16px;margin-bottom:24px;font-size:13px;color:#5a3e00;}
.db-error strong{display:block;margin-bottom:6px;font-size:14px;}
.db-error ol{margin-left:18px;margin-top:6px;line-height:1.8;}
.form-group{margin-bottom:22px;}
.form-label{display:block;font-size:12px;font-weight:500;letter-spacing:1px;text-transform:uppercase;color:var(--ink);margin-bottom:8px;}
.input-wrap{position:relative;}
.input-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#aaa;font-size:15px;}
.form-input{width:100%;padding:14px 16px 14px 44px;border:2px solid var(--border);border-radius:12px;background:#fff;font-family:'DM Sans',sans-serif;font-size:15px;color:var(--ink);transition:all .2s;outline:none;}
.form-input:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(245,200,66,.12);}
.toggle-pass{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;font-size:15px;padding:4px;}
.toggle-pass:hover{color:var(--ink);}
.btn-login{width:100%;padding:15px;background:var(--ink2);color:#fff;border:none;border-radius:12px;font-family:'Syne',sans-serif;font-size:16px;font-weight:700;letter-spacing:.5px;cursor:pointer;transition:all .25s;position:relative;overflow:hidden;margin-top:8px;}
.btn-login::after{content:'';position:absolute;inset:0;background:var(--gold);transform:scaleX(0);transform-origin:left;transition:transform .3s ease;z-index:0;}
.btn-login:hover::after{transform:scaleX(1);}
.btn-login span{position:relative;z-index:1;transition:color .3s;}
.btn-login:hover span{color:var(--ink);}
.login-hint{margin-top:28px;padding:16px;background:rgba(245,200,66,.1);border:1px solid rgba(245,200,66,.3);border-radius:10px;font-size:13px;color:#666;}
.login-hint strong{color:var(--ink);}
@media(max-width:900px){.left-panel{display:none;}.right-panel{width:100%;}}
</style>
</head>
<body>

<div class="left-panel">
  <div class="brand">
    <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
    <div class="brand-name">Student<span>MS</span></div>
  </div>
  <h1 class="hero-title">Manage Students<span>with Precision.</span></h1>
  <p class="hero-sub">A powerful admin panel to manage student records, track enrollment, and keep your institution data organized.</p>
  <div class="features">
    <div class="feature-item">
      <div class="feature-dot"><i class="fas fa-users"></i></div>
      <span class="feature-text">Complete student profile management</span>
    </div>
    <div class="feature-item">
      <div class="feature-dot"><i class="fas fa-search"></i></div>
      <span class="feature-text">Advanced search and filtering</span>
    </div>
    <div class="feature-item">
      <div class="feature-dot"><i class="fas fa-shield-alt"></i></div>
      <span class="feature-text">Secure admin authentication</span>
    </div>
    <div class="feature-item">
      <div class="feature-dot"><i class="fas fa-chart-bar"></i></div>
      <span class="feature-text">Dashboard with real-time statistics</span>
    </div>
  </div>
</div>

<div class="right-panel">
  <div class="login-card">

    <div class="login-header">
      <h2>Admin Login</h2>
      <p>Sign in to access the control panel</p>
    </div>

    <!-- DB CONNECTION ERROR -->
    <?php if ($db_error): ?>
    <div class="db-error">
      <strong>⚠️ Database Connection Error</strong>
      <?= htmlspecialchars($db_error) ?>
      <ol>
        <li>Open <strong>XAMPP Control Panel</strong></li>
        <li>Make sure <strong>MySQL</strong> is started (green)</li>
        <li>Check <code>db.php</code> — username/password correct?</li>
      </ol>
    </div>

    <!-- GENERAL ERROR -->
    <?php elseif ($error): ?>
    <div class="error-box">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <!-- LOGIN FORM -->
    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label">Username</label>
        <div class="input-wrap">
          <i class="fas fa-user input-icon"></i>
          <input
            type="text"
            name="username"
            class="form-input"
            placeholder="Enter username"
            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            required
            autocomplete="username"
          >
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input
            type="password"
            name="password"
            id="password"
            class="form-input"
            placeholder="Enter password"
            required
            autocomplete="current-password"
          >
          <button type="button" class="toggle-pass" onclick="togglePass()">
            <i class="fas fa-eye" id="eye-icon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login">
        <span>Sign In &nbsp;<i class="fas fa-arrow-right"></i></span>
      </button>
    </form>

    <div class="login-hint">
      <strong>Demo credentials:</strong><br>
      Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>password</strong>
    </div>

  </div>
</div>

<script>
function togglePass() {
  const p = document.getElementById('password');
  const i = document.getElementById('eye-icon');
  if (p.type === 'password') {
    p.type = 'text';
    i.className = 'fas fa-eye-slash';
  } else {
    p.type = 'password';
    i.className = 'fas fa-eye';
  }
}
</script>
</body>
</html>