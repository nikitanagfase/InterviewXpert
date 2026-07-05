<?php
require_once 'config.php';
// If already logged in, go to dashboard
if (isLoggedIn()) { redirect('dashboard.php'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InterviewXpert – Smart Interview Analysis Platform</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.how-step { display:flex; gap:20px; align-items:flex-start; padding:24px 0; border-bottom:1px solid var(--border); }
.how-step:last-child { border:none; }
.step-num { width:44px; height:44px; border-radius:50%; background:linear-gradient(135deg,var(--primary),var(--secondary)); color:#fff; font-weight:800; font-size:1.1rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.how-step h4 { font-size:1rem; margin-bottom:4px; }
.how-step p  { font-size:.88rem; color:var(--text-light); }
.testimonial { background:var(--white); border-radius:var(--radius); padding:28px; border:1px solid var(--border); }
.testimonial p { font-size:.93rem; color:var(--text); font-style:italic; margin-bottom:16px; }
.testimonial-author { display:flex; align-items:center; gap:12px; }
.testimonial-avatar { width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,var(--primary),var(--secondary)); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.9rem; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="index.php" class="navbar-brand">Interview<span>Xpert</span></a>
      <div class="navbar-nav">
        <a href="#features" class="nav-link">Features</a>
        <a href="#categories" class="nav-link">Categories</a>
        <a href="login.php"    class="btn btn-outline btn-sm">Login</a>
        <a href="register.php" class="btn btn-primary btn-sm">Get Started</a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge">🎯 Smart Interview Preparation Platform</div>
      <h1>Ace Your <span>Next Interview</span> with Confidence</h1>
      <p>Practice technical and HR interview questions, take timed quizzes, get instant scores, and track your progress — all in one place.</p>
      <div class="hero-btns">
        <a href="register.php" class="btn btn-primary btn-lg">🚀 Start Practicing Free</a>
        <a href="login.php"    class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,.4);">Login to Dashboard</a>
      </div>
      <div class="hero-stats">
        <div>
          <div class="hero-stat-num">60+</div>
          <div class="hero-stat-label">Interview Questions</div>
        </div>
        <div>
          <div class="hero-stat-num">3</div>
          <div class="hero-stat-label">Question Categories</div>
        </div>
        <div>
          <div class="hero-stat-num">100%</div>
          <div class="hero-stat-label">Free to Use</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="section" id="features">
  <div class="container">
    <div class="text-center mb-4">
      <h2 style="font-size:2rem;">Everything You Need to Prepare</h2>
      <p style="color:var(--text-light);margin-top:8px;">A complete interview preparation toolkit built for MCA students and job seekers.</p>
    </div>
    <div class="grid-4">
      <div class="card feature-card card-body">
        <div class="feature-icon blue">📚</div>
        <h3>Curated Questions</h3>
        <p>Access 60+ carefully selected Technical, HR, and Aptitude interview questions.</p>
      </div>
      <div class="card feature-card card-body">
        <div class="feature-icon purple">⏱️</div>
        <h3>Timed Quiz Mode</h3>
        <p>Practice under real interview pressure with a 10-minute countdown timer per session.</p>
      </div>
      <div class="card feature-card card-body">
        <div class="feature-icon green">📊</div>
        <h3>Instant Scoring</h3>
        <p>Get your score instantly with detailed answer review and performance feedback.</p>
      </div>
      <div class="card feature-card card-body">
        <div class="feature-icon orange">🏆</div>
        <h3>Progress Tracking</h3>
        <p>Track your quiz history, best scores, and improvement over time from your dashboard.</p>
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section" id="categories" style="background:#fff;border-top:1px solid var(--border);">
  <div class="container">
    <div class="text-center mb-4">
      <h2 style="font-size:2rem;">Choose Your Category</h2>
      <p style="color:var(--text-light);margin-top:8px;">Select a category to start browsing questions or jump into a quiz.</p>
    </div>
    <div class="grid-3">
      <a href="register.php" class="category-card tech">
        <div class="cat-icon">💻</div>
        <h3>Technical</h3>
        <p>PHP, MySQL, HTML, CSS, JavaScript, OOP, Data Structures, DBMS and more.</p>
        <span class="badge badge-primary">20 Questions</span>
      </a>
      <a href="register.php" class="category-card hr">
        <div class="cat-icon">🤝</div>
        <h3>HR Interview</h3>
        <p>Behavioral questions, communication skills, situational judgment and workplace scenarios.</p>
        <span class="badge badge-secondary">20 Questions</span>
      </a>
      <a href="register.php" class="category-card apt">
        <div class="cat-icon">🧮</div>
        <h3>Aptitude</h3>
        <p>Quantitative aptitude, logical reasoning, series, ratios, time-speed and more.</p>
        <span class="badge badge-success">20 Questions</span>
      </a>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" id="how">
  <div class="container">
    <div class="grid-2" style="gap:60px;align-items:center;">
      <div>
        <h2 style="font-size:2rem;margin-bottom:8px;">How InterviewXpert Works</h2>
        <p style="color:var(--text-light);margin-bottom:32px;">Get interview-ready in four simple steps.</p>
        <div>
          <div class="how-step">
            <div class="step-num">1</div>
            <div><h4>Register & Login</h4><p>Create your free account in seconds. No payment or credit card needed.</p></div>
          </div>
          <div class="how-step">
            <div class="step-num">2</div>
            <div><h4>Choose a Category</h4><p>Pick from Technical, HR, or Aptitude based on your target role.</p></div>
          </div>
          <div class="how-step">
            <div class="step-num">3</div>
            <div><h4>Attempt the Quiz</h4><p>Answer 10 MCQ questions within 10 minutes, just like a real test.</p></div>
          </div>
          <div class="how-step">
            <div class="step-num">4</div>
            <div><h4>Review Your Results</h4><p>See your score, review correct answers, and track your progress.</p></div>
          </div>
        </div>
      </div>
      <div class="grid-2" style="gap:16px;">
        <div class="card card-body text-center" style="padding:32px 20px;">
          <div style="font-size:2.5rem;margin-bottom:8px;">🎯</div>
          <div style="font-size:1.6rem;font-weight:800;color:var(--primary);">95%</div>
          <div style="font-size:.82rem;color:var(--text-light);">Quiz Accuracy Rate</div>
        </div>
        <div class="card card-body text-center" style="padding:32px 20px;">
          <div style="font-size:2.5rem;margin-bottom:8px;">⚡</div>
          <div style="font-size:1.6rem;font-weight:800;color:var(--secondary);">Instant</div>
          <div style="font-size:.82rem;color:var(--text-light);">Score & Feedback</div>
        </div>
        <div class="card card-body text-center" style="padding:32px 20px;">
          <div style="font-size:2.5rem;margin-bottom:8px;">📱</div>
          <div style="font-size:1.6rem;font-weight:800;color:var(--accent);">Mobile</div>
          <div style="font-size:.82rem;color:var(--text-light);">Responsive Design</div>
        </div>
        <div class="card card-body text-center" style="padding:32px 20px;">
          <div style="font-size:2.5rem;margin-bottom:8px;">🔒</div>
          <div style="font-size:1.6rem;font-weight:800;color:var(--warning);">Secure</div>
          <div style="font-size:.82rem;color:var(--text-light);">Encrypted Passwords</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:72px 0;text-align:center;">
  <div class="container">
    <h2 style="color:#fff;font-size:2.2rem;margin-bottom:16px;">Ready to Start Preparing?</h2>
    <p style="color:rgba(255,255,255,.75);font-size:1.05rem;margin-bottom:32px;">Join now and get instant access to 60+ interview questions and quizzes.</p>
    <a href="register.php" class="btn btn-lg" style="background:#fff;color:var(--primary);font-weight:700;">Create Free Account →</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <p style="margin-bottom:6px;"><strong style="color:rgba(255,255,255,.75);">InterviewXpert</strong> – Smart Interview Analysis Platform</p>
    <p>MCA Part-I Sem-II Project | Suryodaya College of Engineering &amp; Technology, Nagpur</p>
    <p style="margin-top:6px;">By Nikita Nagfase &amp; Nikita Selokar | Guide: Prof. Ajay Nanwatkar</p>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
