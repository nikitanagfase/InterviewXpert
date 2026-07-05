<?php
require_once 'auth.php';
requireAdmin();

$catFilter = isset($_GET['cat']) ? $_GET['cat'] : '';
$where     = $catFilter ? "WHERE r.category='" . mysqli_real_escape_string($conn,$catFilter) . "'" : '';
$results = mysqli_query($conn,
    "SELECT r.*, u.full_name as user_name
     FROM results r
     JOIN users u ON r.user_id = u.user_id
     $where
     ORDER BY r.taken_at DESC"
);
$total = mysqli_num_rows($results);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>All Results – Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-wrap{display:flex;min-height:100vh}
.sidebar{width:230px;background:#1e1b4b;padding:24px 0;flex-shrink:0}
.sidebar-brand{color:#fff;font-size:1.1rem;font-weight:800;padding:0 24px 24px;border-bottom:1px solid rgba(255,255,255,.1)}
.sidebar-brand span{color:#a5b4fc}
.sidebar-nav a{display:block;color:rgba(255,255,255,.7);padding:11px 24px;font-size:.9rem;font-weight:500;text-decoration:none;transition:.2s}
.sidebar-nav a:hover,.sidebar-nav a.active{background:rgba(255,255,255,.08);color:#fff;border-left:3px solid #818cf8}
.sidebar-nav .nav-section{padding:16px 24px 6px;font-size:.7rem;font-weight:700;color:rgba(255,255,255,.3);letter-spacing:.1em;text-transform:uppercase}
.main-area{flex:1;background:#f8fafc;overflow-y:auto}
.topbar{background:#fff;padding:16px 28px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0}
.topbar h3{font-size:1.1rem;font-weight:700;color:#1e293b}
.content{padding:28px}
.toolbar{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;align-items:center}
.toolbar select{padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem}
.card-white{background:#fff;border-radius:12px;padding:22px;box-shadow:0 1px 4px rgba(0,0,0,.07)}
table{width:100%;border-collapse:collapse;font-size:.85rem}
th{background:#f1f5f9;padding:10px 14px;text-align:left;font-size:.78rem;font-weight:700;color:#64748b;text-transform:uppercase}
td{padding:11px 14px;border-bottom:1px solid #f1f5f9;color:#374151}
tr:last-child td{border-bottom:none}
.badge-score{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.78rem;font-weight:700}
.score-high{background:#d1fae5;color:#065f46}
.score-mid{background:#fef9c3;color:#854d0e}
.score-low{background:#fee2e2;color:#991b1b}
.badge-cat{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:700}
.cat-Technical{background:#dbeafe;color:#1d4ed8}
.cat-HR{background:#dcfce7;color:#166534}
.cat-Aptitude{background:#fef9c3;color:#854d0e}
</style>
</head>
<body>
<div class="admin-wrap">
  <div class="sidebar">
    <div class="sidebar-brand">Interview<span>Xpert</span></div>
    <div class="sidebar-nav">
      <div class="nav-section">Main</div>
      <a href="dashboard.php">📊 Dashboard</a>
      <div class="nav-section">Content</div>
      <a href="questions.php">❓ Questions</a>
      <div class="nav-section">Reports</div>
      <a href="results.php" class="active">📋 All Results</a>
      <div class="nav-section">Account</div>
      <a href="logout.php">🚪 Logout</a>
    </div>
  </div>

  <div class="main-area">
    <div class="topbar">
      <h3>📋 All Quiz Results <span style="color:#94a3b8;font-weight:400;font-size:.9rem;">(<?= $total ?> records)</span></h3>
    </div>
    <div class="content">

      <div class="toolbar">
        <form method="GET" style="display:flex;gap:10px;">
          <select name="cat" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <option value="Technical" <?= $catFilter==='Technical'?'selected':'' ?>>Technical</option>
            <option value="HR"        <?= $catFilter==='HR'?'selected':'' ?>>HR</option>
            <option value="Aptitude"  <?= $catFilter==='Aptitude'?'selected':'' ?>>Aptitude</option>
          </select>
        </form>
      </div>

      <div class="card-white">
        <table>
          <thead>
            <tr><th>#</th><th>User</th><th>Category</th><th>Score</th><th>Correct</th><th>Feedback</th><th>Date</th></tr>
          </thead>
          <tbody>
          <?php $i=1; while($r = mysqli_fetch_assoc($results)): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><strong><?= htmlspecialchars($r['user_name']) ?></strong></td>
            <td><span class="badge-cat cat-<?= $r['category'] ?>"><?= htmlspecialchars($r['category']) ?></span></td>
            <td>
              <span class="badge-score <?= $r['score_percent']>=60?'score-high':($r['score_percent']>=40?'score-mid':'score-low') ?>">
                <?= $r['score_percent'] ?>%
              </span>
            </td>
            <td><?= $r['correct_answers'] ?> / <?= $r['total_questions'] ?></td>
            <td style="font-size:.8rem;color:#64748b;max-width:200px;"><?= htmlspecialchars($r['feedback']) ?></td>
            <td style="font-size:.8rem;"><?= date('d M Y, h:i A', strtotime($r['taken_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
</body>
</html>