<?php
require_once 'config.php';
requireLogin();

$uid = (int)$_SESSION['user_id'];

if (empty($_SESSION['last_result'])) {
    redirect('quiz.php');
}

$res   = $_SESSION['last_result'];
$pct   = (float)$res['pct'];
$cat   = htmlspecialchars($res['category']);
$total = (int)$res['total'];
$correct = (int)$res['correct'];
$wrong   = $total - $correct;

// Grade
if ($pct >= 80)      { $grade='excellent'; $gLabel='Excellent!';   $gMsg='Outstanding performance! You are interview-ready.'; }
elseif ($pct >= 60)  { $grade='good';      $gLabel='Good Job!';    $gMsg='Great score! A bit more practice and you\'ll be perfect.'; }
elseif ($pct >= 40)  { $grade='average';   $gLabel='Average';      $gMsg='Keep practicing! Focus on the topics you got wrong.'; }
else                 { $grade='poor';       $gLabel='Needs Work';   $gMsg='Don\'t give up! Review the questions and try again.'; }

// Fetch question details for review
$qIds = array_map('intval', $res['question_ids']);
$qIdsStr = implode(',', $qIds);
$qResult = mysqli_query($conn, "SELECT * FROM questions WHERE question_id IN ($qIdsStr) ORDER BY FIELD(question_id, $qIdsStr)");
$qRows = [];
while ($r = mysqli_fetch_assoc($qResult)) $qRows[$r['question_id']] = $r;

$optFields = ['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'];
$catIcons  = ['Technical'=>'💻','HR'=>'🤝','Aptitude'=>'🧮'];

// Clear session result
unset($_SESSION['last_result']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Result – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
@keyframes popIn { 0%{transform:scale(.7);opacity:0} 70%{transform:scale(1.05)} 100%{transform:scale(1);opacity:1} }
.result-score-ring { animation: popIn .5s ease forwards; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="dashboard.php" class="navbar-brand">Interview<span>Xpert</span></a>
      <div class="navbar-nav">
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <a href="questions.php" class="nav-link">Questions</a>
        <a href="quiz.php"      class="nav-link">Take Quiz</a>
        <a href="logout.php"    class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- RESULT HERO -->
<div style="background:linear-gradient(135deg,var(--dark),#2D3748);padding:60px 0 40px;">
  <div class="container result-hero" style="padding:0;">
    <div class="result-score-ring <?= $grade ?>">
      <div style="font-size:2.2rem;font-weight:900;line-height:1;"><?= $pct ?>%</div>
      <div class="result-score-label"><?= $catIcons[$res['category']] ?? '' ?> <?= $cat ?></div>
    </div>
    <div class="result-feedback-badge badge-<?= $grade ?>"><?= $gLabel ?></div>
    <p style="color:rgba(255,255,255,.7);max-width:480px;margin:8px auto 0;font-size:.95rem;"><?= $gMsg ?></p>

    <div class="result-stats">
      <div class="result-stat">
        <div class="result-stat-num" style="color:#10B981;"><?= $correct ?></div>
        <div class="result-stat-lbl" style="color:rgba(255,255,255,.55);">Correct</div>
      </div>
      <div class="result-stat">
        <div class="result-stat-num" style="color:#EF4444;"><?= $wrong ?></div>
        <div class="result-stat-lbl" style="color:rgba(255,255,255,.55);">Incorrect</div>
      </div>
      <div class="result-stat">
        <div class="result-stat-num" style="color:#fff;"><?= $total ?></div>
        <div class="result-stat-lbl" style="color:rgba(255,255,255,.55);">Total</div>
      </div>
      <div class="result-stat">
        <div class="result-stat-num" style="color:#818CF8;"><?= $pct ?>%</div>
        <div class="result-stat-lbl" style="color:rgba(255,255,255,.55);">Score</div>
      </div>
    </div>
  </div>
</div>

<!-- ACTION BUTTONS -->
<div style="background:var(--white);border-bottom:1px solid var(--border);padding:20px 0;">
  <div class="container" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
    <a href="quiz.php?category=<?= urlencode($res['category']) ?>" class="btn btn-primary">🔄 Retake <?= $cat ?> Quiz</a>
    <a href="quiz.php" class="btn btn-ghost">🎯 Try Another Category</a>
    <a href="questions.php?category=<?= urlencode($res['category']) ?>" class="btn btn-ghost">📚 Review Questions</a>
    <a href="dashboard.php" class="btn btn-ghost">📊 Go to Dashboard</a>
  </div>
</div>

<!-- FEEDBACK CARD -->
<div class="section-sm">
  <div class="container" style="max-width:820px;">

    <div class="card mb-4" style="border-left:4px solid <?= $grade==='excellent'?'var(--accent)':($grade==='good'?'var(--primary)':($grade==='average'?'var(--warning)':'var(--danger)')) ?>;">
      <div class="card-body" style="display:flex;gap:16px;align-items:flex-start;">
        <span style="font-size:2rem;"><?= $grade==='excellent'?'🏆':($grade==='good'?'👍':($grade==='average'?'💪':'📖')) ?></span>
        <div>
          <h3 style="margin-bottom:4px;">Performance Feedback</h3>
          <p style="color:var(--text);font-size:.95rem;"><?= htmlspecialchars($res['feedback']) ?></p>
          <p style="color:var(--text-light);font-size:.85rem;margin-top:6px;">
            You answered <strong style="color:var(--accent);"><?= $correct ?> out of <?= $total ?></strong> questions correctly.
            <?php if ($wrong > 0): ?>
            Review the <?= $wrong ?> incorrect answer<?= $wrong > 1 ? 's' : '' ?> below.
            <?php endif; ?>
          </p>
        </div>
      </div>
    </div>

    <!-- ANSWER REVIEW -->
    <h3 style="margin-bottom:20px;">📋 Answer Review</h3>

    <?php foreach($qIds as $idx => $qid):
      $q       = $qRows[$qid] ?? null;
      if (!$q) continue;
      $userAns = strtoupper($res['answers'][$qid] ?? '');
      $corrAns = $q['correct_option'];
      $isRight = $userAns === $corrAns;
    ?>
    <div class="review-item">
      <div class="review-header" style="background:<?= $isRight ? '#F0FDF4' : '#FFF1F2' ?>;">
        <span class="review-icon"><?= $isRight ? '✅' : '❌' ?></span>
        <div style="flex:1;">
          <span style="font-size:.78rem;font-weight:700;color:<?= $isRight ? 'var(--accent-dark)' : 'var(--danger)' ?>;text-transform:uppercase;letter-spacing:.5px;">
            Question <?= $idx + 1 ?> — <?= $isRight ? 'Correct' : 'Incorrect' ?>
          </span>
          <p style="font-weight:600;color:var(--dark);font-size:.95rem;margin-top:2px;"><?= htmlspecialchars($q['question_text']) ?></p>
        </div>
      </div>
      <div class="review-body">
        <?php foreach($optFields as $k => $col):
          $optText   = $q[$col];
          $isCorrect = $k === $corrAns;
          $isUser    = $k === $userAns;
          $cls = '';
          $icon = '';
          if ($isCorrect) { $cls='correct';   $icon='✅'; }
          elseif ($isUser && !$isCorrect) { $cls='incorrect'; $icon='❌'; }
          else { $cls='neutral'; $icon=''; }
        ?>
        <div class="review-option <?= $cls ?>">
          <span style="font-weight:700;min-width:24px;"><?= $k ?>.</span>
          <span><?= htmlspecialchars($optText) ?></span>
          <?php if ($isUser && !$isCorrect): ?><span style="margin-left:auto;font-size:.8rem;font-weight:600;">(Your answer) <?= $icon ?></span><?php endif; ?>
          <?php if ($isCorrect): ?><span style="margin-left:auto;font-size:.8rem;font-weight:600;">Correct <?= $icon ?></span><?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php if (!$userAns): ?>
        <p style="font-size:.82rem;color:var(--warning);margin-top:8px;">⚠️ This question was not answered.</p>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Bottom Actions -->
    <div style="text-align:center;margin-top:36px;padding:36px;background:var(--white);border-radius:var(--radius);border:1px solid var(--border);">
      <h3 style="margin-bottom:8px;">Keep Improving!</h3>
      <p style="color:var(--text-light);margin-bottom:20px;">Practice makes perfect. Take another quiz or review the full question bank.</p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="quiz.php?category=<?= urlencode($res['category']) ?>" class="btn btn-primary">🔄 Retake This Quiz</a>
        <a href="quiz.php" class="btn btn-ghost">🎯 Other Category</a>
        <a href="dashboard.php" class="btn btn-ghost">📊 Dashboard</a>
      </div>
    </div>

  </div><!-- /container -->
</div>

<footer class="footer">
  <div class="container">
    <p>InterviewXpert – Smart Interview Analysis Platform | Suryodaya College, Nagpur</p>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
