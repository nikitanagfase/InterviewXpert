<?php
require_once '../config.php';
require_once 'auth.php';
requireAdmin();

// Stats fetch karo
$total_users     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$total_questions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM questions"))['c'];
$total_results   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM results"))['c'];
$avg_score = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(score_percent) as a FROM results"))['a'];
$avg_score       = $avg_score ? round($avg_score, 1) : 0;

// Recent results
$recent = mysqli_query($conn, "
    SELECT r.*, u.full_name, u.email 
    FROM results r 
    JOIN users u ON r.user_id = u.user_id 
    ORDER BY r.taken_at DESC 
    LIMIT 5
");

// Category wise questions count
$cat_stats = mysqli_query($conn, "SELECT category, COUNT(*) as total FROM questions GROUP BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard – InterviewXpert</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Segoe UI',sans-serif; background:#f1f5f9; display:flex; min-height:100vh; }

/* Sidebar */
.sidebar { width:240px; background:#1e1b4b; color:#fff; display:flex; flex-direction:column; padding:0; position:fixed; height:100vh; }
.sidebar-logo { padding:24px 20px; border-bottom:1px solid #312e81; }
.sidebar-logo h2 { font-size:1.2rem; color:#a5b4fc; }
.sidebar-logo span { font-size:.75rem; color:#6366f1; }
.sidebar-menu { padding:16px 0; flex:1; }
.sidebar-menu a { display:flex; align-items:center; gap:10px; padding:11px 20px; color:#c7d2fe; text-decoration:none; font-size:.9rem; transition:.2s; }
.sidebar-menu a:hover, .sidebar-menu a.active { background:#312e81; color:#fff; border-left:3px solid #818cf8; }
.sidebar-menu .icon { font-size:1.1rem; }
.sidebar-footer { padding:16px 20px; border-top:1px solid #312e81; font-size:.8rem; color:#6366f1; }
.sidebar-footer a { color:#f87171; text-decoration:none; }

/* Main */
.main { margin-left:240px; flex:1; padding:28px; }
.page-header { margin-bottom:24px; }
.page-header h1 { font-size:1.6rem; color:#1e293b; }
.page-header p { color:#64748b; font-size:.9rem; }

/* Stat Cards */
.stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
.stat-card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
.stat-card .label { font-size:.8rem; color:#64748b; font-weight:600; text-transform:uppercase; margin-bottom:8px; }
.stat-card .value { font-size:2rem; font-weight:700; color:#1e293b; }
.stat-card .icon { font-size:1.8rem; float:right; margin-top:-30px; }
.stat-card.blue .value { color:#3b82f6; }
.stat-card.green .value { color:#10b981; }
.stat-card.purple .value { color:#8b5cf6; }
.stat-card.orange .value { color:#f59e0b; }

/* Cards */
.card { background:#fff; border-radius:12px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,.06); margin-bottom:20px; }
.card h3 { font-size:1rem; font-weight:700; color:#1e293b; margin-bottom:16px; border-bottom:2px solid #f1f5f9; padding-bottom:10px; }

/* Table */
table { width:100%; border-collapse:collapse; }
th { text-align:left; font-size:.78rem; color:#64748b; font-weight:600; padding:8px 12px; background:#f8fafc; }
td { padding:10px 12px; font-size:.88rem; color:#374151; border-bottom:1px solid #f1f5f9; }
tr:last-child td { border-bottom:none; }
.badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:.75rem; font-weight:600; }
.badge-tech { background:#dbeafe; color:#1d4ed8; }
.badge-hr { background:#dcfce7; color:#15803d; }
.badge-apt { background:#fef3c7; color:#b45309; }

/* Quick links */
.quick-links { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; }
.quick-link { display:flex; align-items:center; gap:10px; padding:14px; background:#f8fafc; border-radius:10px; text-decoration:none; color:#374151; font-weight:600; font-size:.9rem; border:1.5px solid #e2e8f0; transition:.2s; }
.quick-link:hover { background:#ede9fe; border-color:#8b5cf6; color:#6d28d9; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-logo">
    <h2>⚡ InterviewXpert</h2>
    <span>Admin Panel</span>
  </div>
  <div class="sidebar-menu">
    <a href="dashboard.php" class="active"><span class="icon">🏠</span> Dashboard</a>
    <a href="questions.php"><span class="icon">❓</span> Questions</a>
    <a href="questions_form.php"><span class="icon">➕</span> Add Question</a>
    <a href="results.php"><span class="icon">📊</span> Results</a>
    <a href="../index.php" target="_blank"><span class="icon">🌐</span> View Site</a>
  </div>
  <div class="sidebar-footer">
    Logged in as <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong><br><br>
    <a href="logout.php">🚪 Logout</a>
  </div>
</div>

<!-- Main Content -->
<div class="main">
  <div class="page-header">
    <h1>👋 Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</h1>
    <p>Here's what's happening on InterviewXpert today.</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="label">Total Users</div>
      <div class="value"><?= $total_users ?></div>
      <div class="icon">👥</div>
    </div>
    <div class="stat-card green">
      <div class="label">Total Questions</div>
      <div class="value"><?= $total_questions ?></div>
      <div class="icon">❓</div>
    </div>
    <div class="stat-card purple">
      <div class="label">Quizzes Taken</div>
      <div class="value"><?= $total_results ?></div>
      <div class="icon">📝</div>
    </div>
    <div class="stat-card orange">
      <div class="label">Avg Score</div>
      <div class="value"><?= $avg_score ?>%</div>
      <div class="icon">🎯</div>
    </div>
  </div>

  <!-- Quick Links -->
  <div class="card">
    <h3>⚡ Quick Actions</h3>
    <div class="quick-links">
      <a href="questions_form.php" class="quick-link">➕ Add New Question</a>
      <a href="questions.php" class="quick-link">📋 Manage Questions</a>
      <a href="results.php" class="quick-link">📊 View All Results</a>
    </div>
  </div>

  <!-- Category Stats -->
  <div class="card">
    <h3>📂 Questions by Category</h3>
    <table>
      <tr><th>Category</th><th>Total Questions</th></tr>
      <?php while($cat = mysqli_fetch_assoc($cat_stats)): ?>
      <tr>
        <td>
          <span class="badge <?= $cat['category']==='Technical'?'badge-tech':($cat['category']==='HR'?'badge-hr':'badge-apt') ?>">
            <?= htmlspecialchars($cat['category']) ?>
          </span>
        </td>
        <td><?= $cat['total'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Recent Results -->
  <div class="card">
    <h3>🕐 Recent Quiz Results</h3>
    <table>
      <tr><th>User</th><th>Email</th><th>Category</th><th>Score</th><th>Date</th></tr>
      <?php if(mysqli_num_rows($recent) > 0): ?>
        <?php while($r = mysqli_fetch_assoc($recent)): ?>
        <tr>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td>
            <span class="badge <?= $r['category']==='Technical'?'badge-tech':($r['category']==='HR'?'badge-hr':'badge-apt') ?>">
              <?= htmlspecialchars($r['category']) ?>
            </span>
          </td>
          <td><strong><?= $r['score_percent'] ?>%</strong></td>
          <td><?= date('d M Y', strtotime($r['taken_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:20px;">No quiz results yet.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>

</body>
</html>