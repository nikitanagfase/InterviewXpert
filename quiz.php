<?php
require_once 'config.php';
requireLogin();

$uid      = (int)$_SESSION['user_id'];
$uname    = htmlspecialchars($_SESSION['user_name']);
$catParam = isset($_GET['category']) ? $_GET['category'] : '';
$allowed  = ['Technical','HR','Aptitude'];
$phase    = 'select';

// === HANDLE FORM SUBMISSION (Quiz Answers) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quiz_category'])) {
    $cat         = in_array($_POST['quiz_category'], $allowed) ? $_POST['quiz_category'] : '';
    $questionIds = isset($_POST['question_ids']) ? explode(',', $_POST['question_ids']) : [];
    $totalQ      = count($questionIds);
    $correct     = 0;
    $userAnswers = [];

    foreach ($questionIds as $qid) {
        $qid = (int)$qid;
        $ans = isset($_POST['ans_' . $qid]) ? strtoupper(trim($_POST['ans_' . $qid])) : '';

        // ✅ FIXED: changed 'correct_ans' to 'correct_option' — update if your column name is different
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT correct_option FROM questions WHERE question_id=$qid"));
        $isCorrect = $row && $ans === strtoupper(trim($row['correct_option']));
        if ($isCorrect) $correct++;
        $userAnswers[$qid] = $ans;
    }

    $pct      = $totalQ > 0 ? round(($correct / $totalQ) * 100, 2) : 0;
    $feedback = match(true) {
        $pct >= 80 => 'Excellent! You are very well prepared.',
        $pct >= 60 => 'Good job! A little more practice will help.',
        $pct >= 40 => 'Average performance. Review the topics and try again.',
        default    => 'Needs improvement. Study the questions and retake the quiz.',
    };

    $sCat = mysqli_real_escape_string($conn, $cat);
    mysqli_query($conn,
        "INSERT INTO results (user_id, category, total_questions, correct_answers, score_percent, feedback)
         VALUES ($uid, '$sCat', $totalQ, $correct, $pct, '" . mysqli_real_escape_string($conn,$feedback) . "')"
    );
    $resultId = mysqli_insert_id($conn);

    $_SESSION['last_result'] = [
        'result_id'    => $resultId,
        'category'     => $cat,
        'total'        => $totalQ,
        'correct'      => $correct,
        'pct'          => $pct,
        'feedback'     => $feedback,
        'answers'      => $userAnswers,
        'question_ids' => $questionIds,
    ];
    redirect('result.php');
}

// === QUIZ PHASE: Load questions ===
if ($catParam && in_array($catParam, $allowed)) {
    $phase    = 'quiz';
    $sCat     = mysqli_real_escape_string($conn, $catParam);
    $res      = mysqli_query($conn, "SELECT * FROM questions WHERE category='$sCat' ORDER BY RAND() LIMIT 10");
    $questions = [];
    while ($r = mysqli_fetch_assoc($res)) $questions[] = $r;
    if (empty($questions)) { $phase = 'select'; }
}

$catIcons = ['Technical'=>'💻','HR'=>'🤝','Aptitude'=>'🧮'];
$catDesc  = [
    'Technical' => 'Test your knowledge of PHP, MySQL, HTML/CSS, JavaScript, OOP, Data Structures and more.',
    'HR'        => 'Practice behavioral questions, workplace scenarios, communication and professional ethics.',
    'Aptitude'  => 'Sharpen your quantitative reasoning, logical thinking, series and speed-distance problems.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $phase==='quiz' ? $catParam.' Quiz' : 'Take Quiz' ?> – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.dot-track { display:flex; gap:6px; flex-wrap:wrap; margin-top:12px; }
.q-dot { width:28px; height:28px; border-radius:50%; border:2px solid rgba(255,255,255,.3); background:rgba(255,255,255,.1); display:flex; align-items:center; justify-content:center; font-size:.72rem; font-weight:700; color:rgba(255,255,255,.7); transition:all .2s; }
.q-dot.answered { background:var(--accent); border-color:var(--accent); color:#fff; }

/* Global submit button bar — hidden until all answered */
#global-submit-bar {
    display: none;
    position: sticky;
    bottom: 0;
    z-index: 100;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    padding: 14px 20px;
    text-align: center;
    box-shadow: 0 -4px 16px rgba(0,0,0,.18);
}
#global-submit-bar.show { display: block; }
#globalSubmitBtn {
    font-size: 1rem;
    font-weight: 700;
    padding: 12px 40px;
    border-radius: 8px;
    background: #fff;
    color: #4f46e5;
    border: none;
    cursor: pointer;
    transition: background .2s;
}
#globalSubmitBtn:hover { background: #e0e7ff; }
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
        <a href="quiz.php" class="nav-link active">Take Quiz</a>
        <a href="logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<?php if ($phase === 'select'): ?>
<!-- ============ CATEGORY SELECTION ============ -->
<div class="page-header">
  <div class="container">
    <div class="breadcrumb"><a href="dashboard.php">Dashboard</a> <span>›</span> <span>Take Quiz</span></div>
    <h2>🎯 Choose a Quiz Category</h2>
    <p>Select a category to begin your timed 10-question quiz.</p>
  </div>
</div>

<div class="section-sm">
  <div class="container">
    <div class="grid-3">
      <?php foreach($allowed as $c):
        $cnt = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as n FROM questions WHERE category='".mysqli_real_escape_string($conn,$c)."'"));
      ?>
      <a href="quiz.php?category=<?= urlencode($c) ?>" class="category-card <?= strtolower($c)==='technical'?'tech':(strtolower($c)==='hr'?'hr':'apt') ?>">
        <div class="cat-icon"><?= $catIcons[$c] ?></div>
        <h3><?= $c ?></h3>
        <p><?= $catDesc[$c] ?></p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
          <span class="badge badge-primary"><?= (int)$cnt['n'] ?> Questions</span>
          <span style="font-size:.88rem;font-weight:600;color:var(--primary);">Start →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="card card-body mt-4" style="background:linear-gradient(135deg,#EEF2FF,#E0E7FF);">
      <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
        <span style="font-size:2rem;">ℹ️</span>
        <div>
          <h4 style="margin-bottom:4px;">Quiz Rules</h4>
          <ul style="font-size:.88rem;color:var(--text);list-style:disc;padding-left:20px;">
            <li>Each quiz has <strong>10 multiple-choice questions</strong> from your chosen category.</li>
            <li>You have <strong>10 minutes</strong> total to complete the quiz.</li>
            <li>The quiz auto-submits when time runs out.</li>
            <li>Results and correct answers are shown immediately after submission.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<?php else: // === QUIZ PHASE === ?>

<!-- QUIZ HEADER -->
<div class="quiz-header">
  <div class="container">
    <div class="flex-between flex-wrap" style="gap:16px;">
      <div>
        <h2><?= $catIcons[$catParam] ?> <?= htmlspecialchars($catParam) ?> Quiz</h2>
        <div class="quiz-meta">
          <span class="quiz-meta-item">📝 10 Questions</span>
          <span class="quiz-meta-item">⏱️ 10 Minutes</span>
          <span class="quiz-meta-item">👤 <?= $uname ?></span>
        </div>
        <div class="dot-track">
          <?php for($i=0;$i<count($questions);$i++): ?>
          <div class="q-dot" id="dot-<?= $i ?>"><?= $i+1 ?></div>
          <?php endfor; ?>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
        <div class="timer-circle" id="timer-circle">
          <div class="timer-num" id="timer-num">10:00</div>
          <div class="timer-lbl">Time Left</div>
        </div>
      </div>
    </div>
    <!-- Progress Bar -->
    <div style="margin-top:16px;">
      <div style="display:flex;justify-content:space-between;font-size:.78rem;color:rgba(255,255,255,.6);margin-bottom:6px;">
        <span id="q-counter">Question 1 of <?= count($questions) ?></span>
        <span id="answered-counter">Answered: 0 / <?= count($questions) ?></span>
      </div>
      <div class="progress-wrap">
        <div class="progress-bar" id="quiz-progress-bar" style="width:10%;background:rgba(255,255,255,.7);"></div>
      </div>
    </div>
  </div>
</div>

<!-- QUIZ FORM -->
<div class="section-sm">
  <div class="container quiz-container">
    <form id="quizForm" method="POST" action="quiz.php">
      <input type="hidden" name="quiz_category" value="<?= htmlspecialchars($catParam) ?>">
      <input type="hidden" name="question_ids"  value="<?= implode(',', array_column($questions,'question_id')) ?>">

      <?php $optLabels=['A','B','C','D']; $optFields=['option_a','option_b','option_c','option_d'];
            foreach($questions as $idx => $q): ?>
      <div class="quiz-question-slide" style="display:none;">
        <div class="quiz-question-card">
          <div class="quiz-q-num">Question <?= $idx+1 ?> of <?= count($questions) ?></div>
          <div class="quiz-q-text"><?= htmlspecialchars($q['question_text']) ?></div>
          <?php foreach($optLabels as $ki => $k): ?>
          <label class="option-label">
            <input type="radio" name="ans_<?= $q['question_id'] ?>" value="<?= $k ?>">
            <div class="option-key"><?= $k ?></div>
            <div class="option-text"><?= htmlspecialchars($q[$optFields[$ki]]) ?></div>
          </label>
          <?php endforeach; ?>
        </div>

        <div class="quiz-navigation">
          <button type="button" class="btn btn-ghost" id="prevBtn-<?= $idx ?>" onclick="quizPrev()">← Previous</button>
          <div style="display:flex;gap:12px;">
            <button type="button" class="btn btn-primary" id="nextBtn-<?= $idx ?>" onclick="quizNext()">Next →</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

    </form>
  </div>
</div>

<!-- ✅ GLOBAL SUBMIT BAR — appears once all questions are answered -->
<div id="global-submit-bar">
  <button id="globalSubmitBtn" type="button">
    ✅ Submit Quiz — All <?= count($questions) ?> Questions Answered
  </button>
</div>

<?php endif; ?>

<footer class="footer">
  <div class="container">
    <p>InterviewXpert – Smart Interview Analysis Platform | Suryodaya College, Nagpur</p>
  </div>
</footer>

<script src="assets/js/main.js"></script>
<?php if ($phase === 'quiz'): ?>
<script src="assets/js/quiz.js"></script>
<?php endif; ?>
</body>
</html>