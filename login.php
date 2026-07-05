<?php
require_once 'config.php';
if (isLoggedIn()) { redirect('dashboard.php'); }

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $sEmail = sanitize($conn, $email);
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$sEmail' LIMIT 1");
        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = $user['user_id'];
                $_SESSION['user_name']  = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                redirect('dashboard.php');
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with this email. <a href="register.php">Register here</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-card">
  <div class="auth-card-header">
    <div class="logo">🏆 InterviewXpert</div>
    <p>Welcome back! Login to continue preparing</p>
  </div>
  <div class="auth-card-body">

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($_GET['registered'])): ?>
      <div class="alert alert-success">✅ Account created successfully! Please login.</div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($email) ?>" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Enter your password" required>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
        🔐 Login to My Account
      </button>
    </form>

    <div class="auth-divider"><span>New to InterviewXpert?</span></div>
    <a href="register.php" class="btn btn-outline btn-block">Create Free Account</a>

    <p style="text-align:center;margin-top:16px;"><a href="index.php" style="font-size:.82rem;color:var(--text-light);">← Back to Home</a></p>
  </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
