<?php
require_once '../config.php';


if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php'); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $u   = mysqli_real_escape_string($conn, $username);
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admins WHERE username='$u'"));

        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['admin_id']   = $row['admin_id'];
            $_SESSION['admin_name'] = $row['username'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login – InterviewXpert</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body { background: #f1f5f9; display:flex; align-items:center; justify-content:center; min-height:100vh; }
.login-box { background:#fff; padding:40px; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.10); width:100%; max-width:400px; }
.login-box h2 { margin-bottom:6px; font-size:1.5rem; }
.login-box p  { color:#64748b; margin-bottom:24px; font-size:.9rem; }
.form-group   { margin-bottom:16px; }
.form-group label { display:block; font-size:.85rem; font-weight:600; margin-bottom:6px; color:#374151; }
.form-group input { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:.95rem; box-sizing:border-box; }
.form-group input:focus { outline:none; border-color:#6366f1; }
.btn-full { width:100%; padding:11px; background:#6366f1; color:#fff; border:none; border-radius:8px; font-size:1rem; font-weight:700; cursor:pointer; margin-top:8px; }
.btn-full:hover { background:#4f46e5; }
.alert-err { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:.88rem; }
.badge-admin { display:inline-block; background:#ede9fe; color:#7c3aed; font-size:.75rem; font-weight:700; padding:3px 10px; border-radius:20px; margin-bottom:16px; }
</style>
</head>
<body>
<div class="login-box">
  <span class="badge-admin">🔐 ADMIN PANEL</span>
  <h2>InterviewXpert</h2>
  <p>Sign in to manage the platform</p>
  <?php if ($error): ?>
  <div class="alert-err"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="admin" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button class="btn-full" type="submit">Login to Admin Panel</button>
  </form>
</div>
</body>
</html>