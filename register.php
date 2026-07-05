<?php
require_once 'config.php';
if (isLoggedIn()) { redirect('dashboard.php'); }

$error   = '';
$success = '';
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email exists
        $chk = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '" . sanitize($conn,$email) . "'");
        if (mysqli_num_rows($chk) > 0) {
            $error = 'An account with this email already exists. <a href="login.php">Login instead</a>.';
        } else {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sName  = sanitize($conn, $name);
    $sEmail = sanitize($conn, $email);
    $ins = mysqli_query($conn, "INSERT INTO users (full_name, username, email, password) VALUES ('$sName','$sName','$sEmail','$hashed')");
    if ($ins) {
        $userId = mysqli_insert_id($conn);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $sName;
        $_SESSION['user_email']= $sEmail;
        redirect('dashboard.php');
    } else {
        $error = 'Registration failed. Please try again.';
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
<title>Register – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-card">
  <div class="auth-card-header">
    <div class="logo">&#127959; InterviewXpert</div>
    <p>Create your free account and start preparing</p>
  </div>
  <div class="auth-card-body">

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php" novalidate>
      <div class="form-group">
        <label class="form-label" for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" class="form-control"
               placeholder="e.g. Nikita Nagfase"
               value="<?= htmlspecialchars($name) ?>" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="you@example.com"
               value="<?= htmlspecialchars($email) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Minimum 6 characters" required>
        <div class="progress-wrap mt-1" style="height:5px;">
          <div class="progress-bar" id="pwd-strength" style="width:0%;transition:width .3s;"></div>
        </div>
        <div class="form-hint" id="pwd-label"></div>
      </div>

      <div class="form-group">
        <label class="form-label" for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
               placeholder="Re-enter your password" required>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
        🚀 Create Account
      </button>
    </form>

    <div class="auth-divider"><span>Already have an account?</span></div>
    <a href="login.php" class="btn btn-outline btn-block">Login to Your Account</a>

    <p style="text-align:center;margin-top:16px;"><a href="index.php" style="font-size:.82rem;color:var(--text-light);">← Back to Home</a></p>
  </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
