<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

if (isLoggedIn()) { header("Location: " . SITE_URL . "admin/index.php"); exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required.';
    } else {
        try {
            $result = fetchOne("SELECT id,username,password,email,full_name FROM admin_users WHERE username=?", [$username]);
            if (!empty($result) && password_verify($password, $result['password'])) {
                $_SESSION['admin_id']       = $result['id'];
                $_SESSION['admin_logged_in']= true;
                $_SESSION['admin_username'] = $result['username'];
                $_SESSION['admin_email']    = $result['email'];
                $_SESSION['admin_name']     = $result['full_name'];
                $_SESSION['login_time']     = time();
                $_SESSION['login_success']  = 'Logged in successfully. Welcome, ' . $result['full_name'] . '!';
                header("Location: " . SITE_URL . "admin/index.php"); exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login &mdash; Miraji Bank</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing:border-box; }
    body {
      margin:0; font-family:'Inter',sans-serif;
      min-height:100vh; display:flex; align-items:center; justify-content:center;
      background: linear-gradient(150deg,#030A16 0%,#0A1628 55%,#1E3A6E 100%);
      position:relative; overflow:hidden;
    }
    body::before {
      content:''; position:absolute; inset:0;
      background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 600'%3E%3Ccircle cx='650' cy='100' r='220' fill='rgba(255,255,255,0.04)'/%3E%3Ccircle cx='100' cy='500' r='160' fill='rgba(255,255,255,0.03)'/%3E%3C/svg%3E") no-repeat center/cover;
    }
    body::after {
      content:''; position:absolute; top:-120px; right:-120px;
      width:400px; height:400px; border-radius:50%;
      background:radial-gradient(circle, rgba(212,160,23,0.08) 0%, transparent 70%);
      pointer-events:none;
    }
    .login-wrap {
      position:relative; z-index:1; width:100%; max-width:420px; padding:1rem;
    }
    .login-card {
      background:#fff; border-radius:18px; overflow:hidden;
      box-shadow:0 28px 72px rgba(0,0,0,0.35);
    }
    .login-head {
      background:#0A1628; padding:2rem 2rem 1.6rem; text-align:center;
      border-bottom:3px solid #D4A017;
    }
    .login-head .brand-icon {
      width:54px; height:54px; background:#D4A017; border-radius:13px;
      display:flex; align-items:center; justify-content:center;
      margin:0 auto 0.8rem; font-size:1.45rem; color:#0A1628;
      box-shadow:0 4px 14px rgba(212,160,23,0.35);
    }
    .login-head h1 { color:#fff; font-size:1.32rem; font-weight:800; margin:0 0 0.25rem; letter-spacing:-0.01em; }
    .login-head p  { color:rgba(255,255,255,0.55); font-size:0.79rem; margin:0; }
    .login-body { padding:1.85rem 2rem; }
    .form-group { margin-bottom:1.05rem; }
    .form-group label { display:block; font-size:0.79rem; font-weight:700; color:#0F1E35; margin-bottom:0.38rem; letter-spacing:0.01em; }
    .form-group .input-wrap { position:relative; }
    .form-group .input-wrap i { position:absolute; left:0.85rem; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:0.84rem; }
    .form-group input {
      width:100%; padding:0.62rem 0.9rem 0.62rem 2.3rem;
      border:1.5px solid #CBD5E1; border-radius:9px;
      font-family:'Inter',sans-serif; font-size:0.88rem; color:#0F1E35;
      outline:none; transition:border 0.18s, box-shadow 0.18s; background:#fff;
    }
    .form-group input:focus { border-color:#1E3A6E; box-shadow:0 0 0 3px rgba(10,22,40,0.1); }
    .err-box {
      display:flex; align-items:center; gap:0.5rem;
      background:#FEE2E2; color:#991B1B; border-left:4px solid #DC2626;
      border-radius:0 9px 9px 0; padding:0.72rem 0.95rem; font-size:0.83rem; margin-bottom:1.1rem;
    }
    .btn-login {
      width:100%; padding:0.7rem; background:#0A1628; color:#fff; border:none;
      border-radius:9px; font-family:'Inter',sans-serif; font-size:0.92rem; font-weight:700;
      cursor:pointer; transition:background 0.18s, transform 0.12s;
      display:flex; align-items:center; justify-content:center; gap:0.5rem;
      letter-spacing:0.01em;
    }
    .btn-login:hover { background:#1E3A6E; transform:translateY(-1px); }
    .btn-login:active { transform:none; }
    .back-link { text-align:center; padding:0.9rem 2rem 1.4rem; font-size:0.79rem; }
    .back-link a { color:#64748B; text-decoration:none; transition:color 0.15s; }
    .back-link a:hover { color:#0A1628; }
    .back-link a i { margin-right:0.3rem; }
  </style>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-head">
      <div class="brand-icon"><i class="fas fa-university"></i></div>
      <h1>Admin Login</h1>
      <p>Miraji Bank &mdash; Control Panel</p>
    </div>
    <div class="login-body">
      <?php if ($error): ?>
      <div class="err-box"><i class="fas fa-circle-xmark"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="">
        <div class="form-group">
          <label for="username">Username</label>
          <div class="input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" id="username" name="username" placeholder="Enter username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
          </div>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
          </div>
        </div>
        <button type="submit" class="btn-login">
          <i class="fas fa-right-to-bracket"></i>Sign In
        </button>
      </form>
    </div>
    <div class="back-link">
      <a href="<?= SITE_URL ?>"><i class="fas fa-arrow-left me-1"></i>Back to Website</a>
    </div>
  </div>
</div>
</body>
</html>
