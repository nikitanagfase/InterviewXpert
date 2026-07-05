<?php
require_once 'config.php';
requireLogin();

$allowed  = ['Technical','HR','Aptitude',''];
$category = isset($_GET['category']) && in_array($_GET['category'], $allowed) ? $_GET['category'] : '';
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';

$where = "1=1";
if ($category !== '') {
    $where .= " AND category = '" . mysqli_real_escape_string($conn, $category) . "'";
}
if ($search !== '') {
    $esc    = mysqli_real_escape_string($conn, $search);
    $where .= " AND question_text LIKE '%$esc%'";
}

$result = mysqli_query($conn, "SELECT * FROM questions WHERE $where ORDER BY category, question_id");
$total  = mysqli_num_rows($result);

$catCounts = [];
foreach (['Technical','HR','Aptitude'] as $c) {
    $esc = mysqli_real_escape_string($conn, $c);
    $r   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM questions WHERE category='$esc'"));
    $catCounts[$c] = (int)$r['cnt'];
}

$catColors = ['Technical'=>'primary','HR'=>'secondary','Aptitude'=>'success'];
$catIcons  = ['Technical'=>'💻','HR'=>'🤝','Aptitude'=>'🧮'];
$optKeys   = ['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'];
$dc        = ['easy'=>'badge-success','medium'=>'badge-warning','hard'=>'badge-danger'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interview Questions – InterviewXpert</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
  /* Option button styles */
  .option-btn {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    margin-bottom: 8px;
    background: var(--bg);
    border: 1px solid var(--border);
    cursor: pointer;
    width: 100%;
    text-align: left;
    transition: background 0.2s, border-color 0.2s;
  }
  .option-btn:hover:not(.disabled) {
    background: #EFF6FF;
    border-color: #93C5FD;
  }
  .option-btn.selected-wrong {
    background: #FEF2F2;
    border-color: #FECACA;
  }
  .option-btn.correct-ans {
    background: #F0FDF4;
    border-color: #BBF7D0;
  }
  .option-btn.disabled {
    cursor: not-allowed;
    opacity: 0.85;
  }
  .option-key {
    width: 24px; height: 24px;
    border-radius: 50%;
    background: var(--border);
    color: var(--text);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 700;
    flex-shrink: 0;
    transition: background 0.2s, color 0.2s;
  }
  .option-btn.selected-wrong .option-key {
    background: #EF4444; color: #fff;
  }
  .option-btn.correct-ans .option-key {
    background: var(--accent, #22C55E); color: #fff;
  }
  .option-text {
    font-size: .9rem;
    color: var(--text);
    font-weight: 400;
  }
  .option-btn.correct-ans .option-text {
    color: #166534; font-weight: 600;
  }
  .option-btn.selected-wrong .option-text {
    color: #991B1B; font-weight: 600;
  }
  .result-msg {
    margin-top: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: .88rem;
    font-weight: 600;
    display: none;
  }
  .result-msg.correct-msg {
    background: #F0FDF4; color: #166534;
    border-left: 3px solid #22C55E;
  }
  .result-msg.wrong-msg {
    background: #FEF2F2; color: #991B1B;
    border-left: 3px solid #EF4444;
  }
  .explanation-box {
    margin-top: 10px;
    padding: 12px 16px;
    background: #EFF6FF;
    border-radius: 8px;
    border-left: 3px solid #3B82F6;
    font-size: .82rem;
    color: #1E40AF;
    display: none;
  }
  .try-again-btn {
    margin-top: 10px;
    padding: 6px 16px;
    border-radius: 6px;
    background: var(--primary, #6366F1);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: .82rem;
    font-weight: 600;
    display: none;
  }
  .try-again-btn:hover { opacity: 0.88; }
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
        <a href="questions.php" class="nav-link active">Questions</a>
        <a href="quiz.php"      class="nav-link">Take Quiz</a>
        <a href="logout.php"    class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="container">
    <div class="breadcrumb">
      <a href="dashboard.php">Dashboard</a> <span>›</span> <span>Interview Questions</span>
    </div>
    <h2>📚 Interview Questions</h2>
    <p>Browse and study interview questions by category. Click any option to check your answer!</p>
  </div>
</div>

<div class="section-sm">
  <div class="container">

    <!-- Category Filter Tabs -->
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
      <a href="questions.php"
         class="btn <?= $category==='' ? 'btn-primary' : 'btn-ghost' ?> btn-sm">
        All <span class="badge badge-primary" style="margin-left:4px;"><?= array_sum($catCounts) ?></span>
      </a>
      <?php foreach(['Technical','HR','Aptitude'] as $c): ?>
      <a href="questions.php?category=<?= urlencode($c) ?>"
         class="btn <?= $category===$c ? 'btn-primary' : 'btn-ghost' ?> btn-sm">
        <?= $catIcons[$c] ?> <?= $c ?>
        <span class="badge badge-<?= $catColors[$c] ?>" style="margin-left:4px;"><?= $catCounts[$c] ?></span>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Search + Start Quiz -->
    <div class="questions-filter">
      <form method="GET" action="questions.php" style="display:flex;gap:12px;flex:1;flex-wrap:wrap;">
        <?php if ($category): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
        <input type="text" name="search" class="form-control" style="flex:1;min-width:200px;"
               placeholder="🔍 Search questions..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search): ?>
        <a href="questions.php<?= $category ? '?category='.$category : '' ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
      </form>
      <?php if ($category): ?>
      <a href="quiz.php?category=<?= urlencode($category) ?>" class="btn btn-accent">🎯 Quiz: <?= $category ?></a>
      <?php else: ?>
      <a href="quiz.php" class="btn btn-accent">🎯 Start Quiz</a>
      <?php endif; ?>
    </div>

    <!-- Results Count -->
    <p style="font-size:.88rem;color:var(--text-light);margin-bottom:20px;">
      Showing <strong><?= $total ?></strong> question<?= $total != 1 ? 's' : '' ?>
      <?= $category ? "in <strong>$category</strong>" : '' ?>
      <?= $search ? "matching <strong>\"".htmlspecialchars($search)."\"</strong>" : '' ?>
    </p>

    <!-- Questions List -->
    <?php if ($total === 0): ?>
      <div class="card card-body text-center" style="padding:60px 20px;">
        <div style="font-size:3rem;margin-bottom:12px;">🔍</div>
        <p style="font-weight:600;color:var(--dark);font-size:1.05rem;">No questions found</p>
        <p style="color:var(--text-light);margin:8px 0 20px;">Try adjusting your filters or search term.</p>
        <a href="questions.php" class="btn btn-primary">View All Questions</a>
      </div>
    <?php else: ?>

      <?php
      $currentCat = null;
      $qNum = 0;
      while($q = mysqli_fetch_assoc($result)):
        if ($category === '' && $q['category'] !== $currentCat):
          $currentCat = $q['category'];
          $qNum = 0;
      ?>
      <div style="margin:28px 0 16px;display:flex;align-items:center;gap:12px;">
        <span style="font-size:1.5rem;"><?= $catIcons[$currentCat] ?? '📋' ?></span>
        <h3 style="font-size:1.1rem;"><?= $currentCat ?> Questions</h3>
        <span class="badge badge-<?= $catColors[$currentCat] ?? 'primary' ?>"><?= $catCounts[$currentCat] ?? 0 ?></span>
        <a href="quiz.php?category=<?= urlencode($currentCat) ?>" class="btn btn-ghost btn-sm" style="margin-left:auto;">Take Quiz</a>
      </div>
      <?php endif; $qNum++; ?>

      <?php
        $qid  = $q['question_id'];
        $diff = strtolower($q['difficulty']);
        $correctKey = $q['correct_option']; // A, B, C, or D
        $explanation = htmlspecialchars($q['explanation'] ?? '');
      ?>

      <!-- Question Card -->
      <div class="question-item" id="q<?= $qid ?>">
        <div class="question-header" onclick="toggleQuestion(<?= $qid ?>)" style="cursor:pointer;">
          <div class="question-num"><?= $qNum ?></div>
          <div class="question-text"><?= htmlspecialchars($q['question_text']) ?></div>
          <div style="display:flex;align-items:center;gap:10px;">
            <span class="badge <?= $dc[$diff] ?? 'badge-primary' ?>"><?= ucfirst($diff) ?></span>
            <span class="question-toggle" id="toggle-<?= $qid ?>">▼</span>
          </div>
        </div>

        <!-- Answer Panel — hidden by default -->
        <div class="question-answer" id="ans-<?= $qid ?>" style="display:none;">
          <p style="font-size:.82rem;color:var(--text-light);margin-bottom:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">
            👆 Click an option to check your answer:
          </p>

          <!-- Options — correct key stored in data attribute, NOT pre-highlighted -->
          <div id="opts-<?= $qid ?>" data-correct="<?= $correctKey ?>" data-answered="0">
            <?php foreach($optKeys as $key => $col): ?>
            <button class="option-btn"
                    id="opt-<?= $qid ?>-<?= $key ?>"
                    onclick="checkAnswer(<?= $qid ?>, '<?= $key ?>')">
              <span class="option-key"><?= $key ?></span>
              <span class="option-text"><?= htmlspecialchars($q[$col]) ?></span>
            </button>
            <?php endforeach; ?>
          </div>

          <!-- Result messages -->
          <div class="result-msg correct-msg" id="msg-correct-<?= $qid ?>">
            ✅ Correct! Well done!
          </div>
          <div class="result-msg wrong-msg" id="msg-wrong-<?= $qid ?>">
            ❌ Wrong answer. The correct answer is highlighted in green below.
          </div>

          <!-- Explanation (shown after answering) -->
          <?php if (!empty($q['explanation'])): ?>
          <div class="explanation-box" id="exp-<?= $qid ?>">
            💡 <strong>Explanation:</strong> <?= $explanation ?>
          </div>
          <?php endif; ?>

          <!-- Try Again button -->
          <button class="try-again-btn" id="retry-<?= $qid ?>" onclick="resetQuestion(<?= $qid ?>)">
            🔄 Try Again
          </button>
        </div>
      </div>

      <?php endwhile; ?>
    <?php endif; ?>

    <!-- Bottom CTA -->
    <div style="text-align:center;margin-top:40px;padding:40px;background:var(--white);border-radius:var(--radius);border:1px solid var(--border);">
      <h3 style="margin-bottom:8px;">Ready to Test Your Knowledge?</h3>
      <p style="color:var(--text-light);margin-bottom:20px;">Take a timed quiz and see how well you score!</p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="quiz.php?category=Technical"  class="btn btn-primary">💻 Technical Quiz</a>
        <a href="quiz.php?category=HR"         class="btn btn-primary" style="background:var(--secondary);border-color:var(--secondary);">🤝 HR Quiz</a>
        <a href="quiz.php?category=Aptitude"   class="btn btn-primary" style="background:var(--accent);border-color:var(--accent);">🧮 Aptitude Quiz</a>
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
<script>
  // Toggle question open/close
  function toggleQuestion(qid) {
    const ans    = document.getElementById('ans-' + qid);
    const toggle = document.getElementById('toggle-' + qid);
    if (ans.style.display === 'none' || ans.style.display === '') {
      ans.style.display = 'block';
      toggle.textContent = '▲';
    } else {
      ans.style.display = 'none';
      toggle.textContent = '▼';
    }
  }

  // Check selected answer
  function checkAnswer(qid, selectedKey) {
    const container = document.getElementById('opts-' + qid);

    // Prevent re-answering
    if (container.dataset.answered === '1') return;
    container.dataset.answered = '1';

    const correctKey = container.dataset.correct;

    // Disable all buttons
    container.querySelectorAll('.option-btn').forEach(btn => {
      btn.classList.add('disabled');
    });

    const selectedBtn = document.getElementById('opt-' + qid + '-' + selectedKey);
    const correctBtn  = document.getElementById('opt-' + qid + '-' + correctKey);

    if (selectedKey === correctKey) {
      // Correct answer
      selectedBtn.classList.add('correct-ans');
      selectedBtn.querySelector('.option-text').innerHTML += ' ✅';
      document.getElementById('msg-correct-' + qid).style.display = 'block';
    } else {
      // Wrong answer
      selectedBtn.classList.add('selected-wrong');
      selectedBtn.querySelector('.option-text').innerHTML += ' ❌';
      correctBtn.classList.add('correct-ans');
      correctBtn.querySelector('.option-text').innerHTML += ' ✅ <em style="font-size:.8rem;">(Correct Answer)</em>';
      document.getElementById('msg-wrong-' + qid).style.display = 'block';
    }

    // Show explanation & try again
    const exp   = document.getElementById('exp-' + qid);
    const retry = document.getElementById('retry-' + qid);
    if (exp)   exp.style.display   = 'block';
    if (retry) retry.style.display = 'inline-block';
  }

  // Reset question so user can try again
  function resetQuestion(qid) {
    const container = document.getElementById('opts-' + qid);
    container.dataset.answered = '0';

    // Reset all option buttons
    container.querySelectorAll('.option-btn').forEach(btn => {
      btn.classList.remove('correct-ans','selected-wrong','disabled');
      // Restore original option text (strip appended icons)
      const textEl = btn.querySelector('.option-text');
      textEl.innerHTML = textEl.textContent
        .replace(/\s*✅.*$/,'')
        .replace(/\s*❌.*$/,'')
        .trim();
    });

    // Hide messages
    const msgC = document.getElementById('msg-correct-' + qid);
    const msgW = document.getElementById('msg-wrong-'   + qid);
    const exp  = document.getElementById('exp-'         + qid);
    const retry= document.getElementById('retry-'       + qid);
    if (msgC)  msgC.style.display  = 'none';
    if (msgW)  msgW.style.display  = 'none';
    if (exp)   exp.style.display   = 'none';
    if (retry) retry.style.display = 'none';
  }
</script>
</body>
</html>