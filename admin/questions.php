<?php
require_once 'auth.php';
requireAdmin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM questions WHERE question_id=$id");
    header('Location: questions.php?msg=deleted'); exit;
}

$catFilter = isset($_GET['cat']) ? $_GET['cat'] : '';
$where     = $catFilter ? "WHERE category='" . mysqli_real_escape_string($conn,$catFilter) . "'" : '';
$questions = mysqli_query($conn, "SELECT * FROM questions $where ORDER BY question_id DESC");
$total     = mysqli_num_rows($questions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Questions – Admin</title>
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
.toolbar{display:flex;gap:12px;align-items:center;margin-bottom:20px;flex-wrap:wrap}
.toolbar select{padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem}
.btn-add{background:#6366f1;color:#fff;padding:9px 20px;border-radius:8px;text-decoration:none;font-size:.88rem;font-weight:700}
.btn-add:hover{background:#4f46e5}
.card-white{background:#fff;border-radius:12px;padding:22px;box-shadow:0 1px 4px rgba(0,0,0,.07)}
table{width:100%;border-collapse:collapse;font-size:.85rem}
th{background:#f1f5f9;padding:10px 14px;text-align:left;font-size:.78rem;font-weight:700;color:#64748b;text-transform:uppercase}
td{padding:11px 14px;border-bottom:1px solid #f1f5f9;color:#374151;vertical-align:middle}
tr:last-child td{border-bottom:none}
.q-text{max-width:340px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.badge-cat{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:700}
.cat-technical{background:#dbeafe;color:#1d4ed8}
.cat-hr{background:#dcfce7;color:#166534}
.cat-aptitude{background:#fef9c3;color:#854d0e}
.btn-edit{background:#e0e7ff;color:#4338ca;padding:5px 12px;border-radius:6px;text-decoration:none;font-size:.8rem;font-weight:600}
.btn-del{background:#fee2e2;color:#b91c1c;padding:5px 12px;border-radius:6px;text-decoration:none;font-size:.8rem;font-weight:600}
.alert-ok{background:#d1fae5;color:#065f46;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:.88rem}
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
      <h3>❓ Manage Questions <span style="color:#94a3b8;font-weight:400;font-size:.9rem;">(<?= $total ?> total)</span></h3>
    </div>
    <div class="content">

      <?php if(isset($_GET['msg'])): ?>
      <div class="alert-ok">
        <?= $_GET['msg']==='deleted' ? '🗑️ Question deleted.' : '✅ Question saved successfully.' ?>
      </div>
      <?php endif; ?>

      <div class="toolbar">
        <form method="GET" style="display:flex;gap:10px;align-items:center;">
          <select name="cat" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <option value="Technical"  <?= $catFilter==='Technical'?'selected':'' ?>>Technical</option>
            <option value="HR"         <?= $catFilter==='HR'?'selected':'' ?>>HR</option>
            <option value="Aptitude"   <?= $catFilter==='Aptitude'?'selected':'' ?>>Aptitude</option>
          </select>
        </form>
       <a href="questions_form.php" class="btn-add">+ Add Question</a>
      </div>

      <div class="card-white">
        <table>
          <thead>
            <tr><th>#</th><th>Question</th><th>Category</th><th>Options</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php $i=1; while($q = mysqli_fetch_assoc($questions)): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><div class="q-text" title="<?= htmlspecialchars($q['question_text']) ?>"><?= htmlspecialchars($q['question_text']) ?></div></td>
            <td>
              <span class="badge-cat cat-<?= strtolower($q['category']) ?>">
                <?= htmlspecialchars($q['category']) ?>
              </span>
            </td>
            <td style="font-size:.78rem;color:#64748b;">
              A/B/C/D
            </td>
            <td>
              <a href="questions_form.php?id=<?= $q['question_id'] ?>" class="btn-edit">✏️ Edit</a>
              &nbsp;
              <a href="questions.php?delete=<?= $q['question_id'] ?>" class="btn-del"
                 onclick="return confirm('Delete this question?')">🗑️ Delete</a>
            </td>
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