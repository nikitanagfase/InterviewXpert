<?php
require_once 'config.php';
requireLogin();

$uid   = (int)$_SESSION['user_id'];
$uname = htmlspecialchars($_SESSION['user_name']);

// Total quizzes taken
$totalRes = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c, COALESCE(AVG(score_percent),0) as avg_score,
            COALESCE(MAX(score_percent),0) as best_score
     FROM results WHERE user_id = $uid"));

$totalQuizzes = (int)$totalRes['c'];
$avgScore     = round((float)$totalRes['avg_score'], 1);
$bestScore    = round((float)$totalRes['best_score'], 1);

// Category breakdown
$cats = ['Technical','HR','Aptitude'];
$catStats = [];
foreach ($cats as $cat) {
    $esc = mysqli_real_escape_string($conn, $cat);
    $r   = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as cnt, COALESCE(MAX(score_percent),0) as best
         FROM results WHERE user_id=$uid AND category='$esc'"));
    $catStats[$cat] = $r;
}

// Recent 5 results
$recentRes = mysqli_query($conn,
    "SELECT * FROM results WHERE user_id=$uid ORDER BY taken_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.main-content { padding: 40px 0; }
.recent-table { width:100%; border-collapse:collapse; }
.recent-table th { font-size:.8rem; font-weight:700; color:var(--text-light); text-transform:uppercase; letter-spacing:.5px; padding:10px 16px; background:var(--bg); border-bottom:1px solid var(--border); text-align:left; }
.recent-table td { padding:14px 16px; border-bottom:1px solid var(--border); font-size:.9rem; }
.recent-table tr:last-child td { border:none; }
.recent-table tr:hover td { background:var(--bg); }
.empty-state { text-align:center; padding:48px 20px; color:var(--text-light); }
.empty-state .empty-icon { font-size:3rem; margin-bottom:12px; }
.cat-progress-item { margin-bottom:16px; }
.cat-progress-label { display:flex; justify-content:space-between; margin-bottom:6px; font-size:.88rem; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="dashboard.php" class="navbar-brand">Interview<span>Xpert</span></a>
      <div class="navbar-nav">
        <a href="dashboard.php"  class="nav-link active">Dashboard</a>
        <a href="questions.php"  class="nav-link">Questions</a>
        <a href="quiz.php"       class="nav-link">Take Quiz</a>
        <a href="logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- DASHBOARD HEADER -->
<div class="dashboard-header">
  <div class="container">
    <div class="flex-between flex-wrap" style="gap:16px;">
      <div>
        <p style="color:rgba(255,255,255,.6);font-size:.85rem;margin-bottom:4px;">Welcome back,</p>
        <h2>👋 <?= $uname ?></h2>
        <p style="margin-top:4px;"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="questions.php" class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.2);">📚 Browse Questions</a>
        <a href="quiz.php" class="btn btn-primary">🎯 Start New Quiz</a>
      </div>
    </div>
  </div>
</div>

<div class="main-content">
  <div class="container">

    <!-- STAT CARDS -->
    <div class="grid-4 mb-4">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(79,70,229,.1);">🎯</div>
        <div>
          <div class="stat-num"><?= $totalQuizzes ?></div>
          <div class="stat-label">Quizzes Taken</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.1);">📊</div>
        <div>
          <div class="stat-num"><?= $avgScore ?>%</div>
          <div class="stat-label">Average Score</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.1);">🏆</div>
        <div>
          <div class="stat-num"><?= $bestScore ?>%</div>
          <div class="stat-label">Best Score</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(124,58,237,.1);">📁</div>
        <div>
          <div class="stat-num"><?= count(array_filter($catStats, fn($c) => $c['cnt'] > 0)) ?>/3</div>
          <div class="stat-label">Categories Tried</div>
        </div>
      </div>
    </div>

    <div class="grid-2" style="gap:28px;">

      <!-- LEFT: Category Performance -->
      <div>
        <div class="card mb-3">
          <div class="card-header"><h3 style="font-size:1rem;">📈 Performance by Category</h3></div>
          <div class="card-body">
            <?php foreach ($cats as $cat):
              $info   = $catStats[$cat];
              $best   = (float)$info['best'];
              $cnt    = (int)$info['cnt'];
              $icons  = ['Technical'=>'💻','HR'=>'🤝','Aptitude'=>'🧮'];
              $colors = ['Technical'=>'var(--primary)','HR'=>'var(--secondary)','Aptitude'=>'var(--accent)'];
            ?>
            <div class="cat-progress-item">
              <div class="cat-progress-label">
                <span><?= $icons[$cat] ?> <?= $cat ?> <small style="color:var(--text-light);">(<?= $cnt ?> quiz<?= $cnt != 1 ? 'zes' : '' ?>)</small></span>
                <span style="font-weight:700;color:<?= $colors[$cat] ?>;"><?= $cnt > 0 ? $best.'%' : 'Not attempted' ?></span>
              </div>
              <div class="progress-wrap">
                <div class="progress-bar" style="width:<?= $best ?>%;background:<?= $colors[$cat] ?>;"></div>
              </div>
            </div>
            <?php endforeach; ?>

            <div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">
              <?php foreach ($cats as $cat): ?>
              <a href="quiz.php?category=<?= urlencode($cat) ?>" class="btn btn-ghost btn-sm">Start <?= $cat ?> Quiz</a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
          <div class="card-header"><h3 style="font-size:1rem;">⚡ Quick Actions</h3></div>
          <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
            <a href="questions.php?category=Technical" class="btn btn-outline" style="justify-content:flex-start;">💻 Browse Technical Questions</a>
            <a href="questions.php?category=HR" class="btn btn-outline" style="justify-content:flex-start;">🤝 Browse HR Questions</a>
            <a href="questions.php?category=Aptitude" class="btn btn-outline" style="justify-content:flex-start;">🧮 Browse Aptitude Questions</a>
            <a href="quiz.php" class="btn btn-primary" style="justify-content:flex-start;">🚀 Take a Random Quiz</a>
          </div>
        </div>
      </div>

      <!-- RIGHT: Recent Results -->
      <div class="card">
        <div class="card-header">
          <h3 style="font-size:1rem;">📋 Recent Quiz Results</h3>
        </div>
        <?php if ($totalQuizzes === 0): ?>
          <div class="empty-state">
            <div class="empty-icon">📝</div>
            <p style="font-weight:600;color:var(--dark);">No quizzes taken yet</p>
            <p style="font-size:.88rem;margin:8px 0 20px;">Take your first quiz to see your performance here.</p>
            <a href="quiz.php" class="btn btn-primary">Start First Quiz</a>
          </div>
        <?php else: ?>
          <div style="overflow-x:auto;">
            <table class="recent-table">
              <thead>
                <tr>
                  <th>Category</th>
                  <th>Score</th>
                  <th>Result</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php while($r = mysqli_fetch_assoc($recentRes)):
                  $pct = (float)$r['score_percent'];
                  $grade = $pct >= 80 ? ['Excellent','badge-success'] : ($pct >= 60 ? ['Good','badge-primary'] : ($pct >= 40 ? ['Average','badge-warning'] : ['Poor','badge-danger']));
                ?>
                <tr>
                  <td><?= htmlspecialchars($r['category']) ?></td>
                  <td><strong><?= $r['correct_answers'] ?>/<?= $r['total_questions'] ?> (<?= $pct ?>%)</strong></td>
                  <td><span class="badge <?= $grade[1] ?>"><?= $grade[0] ?></span></td>
                  <td style="font-size:.82rem;color:var(--text-light);"><?= date('d M, H:i', strtotime($r['taken_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    </div><!-- /grid-2 -->

  </div><!-- /container -->
</div><!-- /main-content -->

<footer class="footer">
  <div class="container">
    <p>InterviewXpert – Smart Interview Analysis Platform | Suryodaya College, Nagpur</p>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
