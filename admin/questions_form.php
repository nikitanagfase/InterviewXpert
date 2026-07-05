<?php
require_once 'auth.php';
requireAdmin();
$id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit   = $id > 0;
$q        = ['question_text'=>'','category'=>'Technical','option_a'=>'','option_b'=>'','option_c'=>'','option_d'=>'','correct_option'=>'A'];

if ($isEdit) {
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM questions WHERE question_id=$id"));
    if ($row) $q = $row;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text    = trim($_POST['question_text'] ?? '');
    $cat     = in_array($_POST['category'],['Technical','HR','Aptitude']) ? $_POST['category'] : 'Technical';
    $optA    = trim($_POST['option_a'] ?? '');
    $optB    = trim($_POST['option_b'] ?? '');
    $optC    = trim($_POST['option_c'] ?? '');
    $optD    = trim($_POST['option_d'] ?? '');
    $correct = in_array(strtoupper($_POST['correct_ans'] ?? ''),['A','B','C','D']) ? strtoupper($_POST['correct_ans']) : 'A';

    if (!$text || !$optA || !$optB || !$optC || !$optD) {
        $error = 'All fields are required.';
    } else {
        $col  = 'correct_option';
        $text = mysqli_real_escape_string($conn, $text);
        $cat  = mysqli_real_escape_string($conn, $cat);
        $optA = mysqli_real_escape_string($conn, $optA);
        $optB = mysqli_real_escape_string($conn, $optB);
        $optC = mysqli_real_escape_string($conn, $optC);
        $optD = mysqli_real_escape_string($conn, $optD);

        if ($isEdit) {
            mysqli_query($conn,
                "UPDATE questions SET
                    question_text='$text', category='$cat',
                    option_a='$optA', option_b='$optB',
                    option_c='$optC', option_d='$optD',
                    $col='$correct'
                 WHERE question_id=$id"
            );
        } else {
            mysqli_query($conn,
                "INSERT INTO questions (question_text, category, option_a, option_b, option_c, option_d, $col)
                 VALUES ('$text','$cat','$optA','$optB','$optC','$optD','$correct')"
            );
        }
        header('Location: questions.php?msg=saved'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $isEdit ? 'Edit' : 'Add' ?> Question – Admin</title>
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
.content{padding:28px;max-width:700px}
.card-white{background:#fff;border-radius:12px;padding:28px;box-shadow:0 1px 4px rgba(0,0,0,.07)}
.form-group{margin-bottom:18px}
.form-group label{display:block;font-size:.85rem;font-weight:600;margin-bottom:6px;color:#374151}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.93rem;box-sizing:border-box;font-family:inherit}
.form-group textarea{min-height:80px;resize:vertical}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#6366f1}
.options-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.btn-save{background:#6366f1;color:#fff;padding:11px 32px;border:none;border-radius:8px;font-size:.95rem;font-weight:700;cursor:pointer}
.btn-save:hover{background:#4f46e5}
.btn-cancel{background:#f1f5f9;color:#374151;padding:11px 24px;border:none;border-radius:8px;font-size:.95rem;font-weight:600;cursor:pointer;text-decoration:none;margin-left:10px}
.alert-err{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:.88rem}
.correct-row{display:flex;gap:12px;margin-top:4px}
.correct-row label{display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:500;font-size:.9rem;padding:8px 16px;border:2px solid #e2e8f0;border-radius:8px;transition:.2s}
.correct-row input[type=radio]{accent-color:#6366f1}
.correct-row label:has(input:checked){border-color:#6366f1;background:#eef2ff;color:#4338ca}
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
      <a href="questions.php" class="active">❓ Questions</a>
      <div class="nav-section">Reports</div>
      <a href="results.php">📋 All Results</a>
      <div class="nav-section">Account</div>
      <a href="logout.php">🚪 Logout</a>
    </div>
  </div>

  <div class="main-area">
    <div class="topbar">
      <h3><?= $isEdit ? '✏️ Edit Question' : '➕ Add New Question' ?></h3>
    </div>
    <div class="content">
      <div class="card-white">
        <?php if($error): ?>
        <div class="alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label>Category</label>
            <select name="category">
              <?php foreach(['Technical','HR','Aptitude'] as $c): ?>
              <option value="<?= $c ?>" <?= $q['category']===$c?'selected':'' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Question Text</label>
            <textarea name="question_text" required><?= htmlspecialchars($q['question_text']) ?></textarea>
          </div>

          <div class="form-group">
            <label>Options</label>
            <div class="options-grid">
              <?php foreach(['a','b','c','d'] as $opt): ?>
              <div>
                <input type="text" name="option_<?= $opt ?>"
                       placeholder="Option <?= strtoupper($opt) ?>"
                       value="<?= htmlspecialchars($q['option_'.$opt]) ?>" required>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="form-group">
            <label>Correct Answer</label>
            <div class="correct-row">
              <?php foreach(['A','B','C','D'] as $k): ?>
              <label>
                <input type="radio" name="correct_ans" value="<?= $k ?>"
                  <?= strtoupper($q['correct_option'] ?? 'A')===$k ? 'checked' : '' ?>>
                <?= $k ?>
              </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div style="margin-top:24px;">
            <button type="submit" class="btn-save">
              <?= $isEdit ? '💾 Update Question' : '➕ Add Question' ?>
            </button>
            <a href="questions.php" class="btn-cancel">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>