<?php
require_once 'functions.php';

// Clear cookie if user didn’t check remember me
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='login'){
    if(!isset($_POST['rememberMe'])){
        setcookie('tranzio_user', '', time() - 3600, '/');
    }
}

// Handle signup
$signupMsg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='signup'){
    $name = trim($_POST['signupName'] ?? '');
    $email = trim($_POST['signupEmail'] ?? '');
    $pass = $_POST['signupPass'] ?? '';
    $role = $_POST['signupRole'] ?? 'customer';
    if(!$name || !$email || !$pass) {
        $signupMsg = 'Please fill all fields';
    } else {
        $r = registerUser($name, $email, $pass, $role); // this now uses mysqli
        header('Location: success.php');
    }
}

// Handle login
$loginMsg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='login'){
    $user = trim($_POST['loginUser'] ?? '');
    $pass = $_POST['loginPass'] ?? '';
    $role = $_POST['loginRole'] ?? 'customer';
    $remember = isset($_POST['rememberMe']);

    if(!$user || !$pass) {
        $loginMsg = 'Please fill both fields';
    } else {
        $r = loginUser($user, $pass); // this now uses mysqli + no hashing
        if($r['ok']){
            if($remember){
                setcookie('tranzio_user', $user, time() + 60*60*24*30, '/');
            }
            if ($r['role'] == 'admin') {
                header('Location: admin.php');
            } elseif ($r['role'] == 'courier') {
                header('Location: courier.php');
            } else {
                header('Location: user_dashboard.php');
            }
            exit;
        } else {
            $loginMsg = $r['msg'];
        }
    }
}

// Quick track shortcut
if(isset($_GET['quick']) && $_GET['quick']){
    $t = trim($_GET['quick']);
    header('Location: quick_track.php?trackNum=' . urlencode($t));
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>TRANZIO PARCELLO — Login / Sign Up</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body class="page-auth">
  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        <img src="logo.png" alt="Tranzio Logo" class="logo" onerror="this.style.display='none'">
        <div class="brand-text">
          <div class="title">TRANZIO PARCELLO</div>
          <div class="subtitle">ParcelTracker – TRANZIO</div>
          <div class="tagline">"<em>Track. Trust. Tranzio.</em>"</div>
        </div>
      </div>
    </div>
  </header>

  <main class="auth-container">
    <section class="auth-card card">
      <div class="auth-split">
        <div class="auth-left">
          <h2>Quick Track</h2>
          <p class="muted">Enter tracking number and press Track.</p>
          <form method="get" class="quick-track">
            <input type="text" name="quick" id="quickTrackInput" placeholder="e.g. TRZ20251009001" required>
            <div class="row">
              <button class="btn primary" type="submit">Track</button>
            </div>
          </form>
          <hr class="sep">
          <div class="brand-hero">
            <h3>Parcel tracking made easy</h3>
            <p class="muted">Shortcut tracking and account access in one page.</p>
          </div>
        </div>

        <div class="auth-right">
          <div class="tabs">
            <button class="tab-btn active" data-tab="loginTab" onclick="switchAuthTab(event)">Login</button>
            <button class="tab-btn" data-tab="signupTab" onclick="switchAuthTab(event)">Sign Up</button>
          </div>

          <div id="loginTab" class="tab-panel active">
            <form method="post">
              <input type="hidden" name="action" value="login">
              <input type="hidden" name="loginRole" value="customer">

              <label class="field"><span>Email or username</span>
                <input type="text" id="loginUser" name="loginUser" placeholder="you@example.com or username" autocomplete="off">
              </label>

              <label class="field"><span>Password</span>
                <input type="password" id="loginPass" name="loginPass" placeholder="Password">
              </label>

              <div class="row row-inline">
                <label class="checkbox-inline">
                  <input type="checkbox" id="rememberMe" name="rememberMe"> Remember me
                </label>
                <a href="#" class="link" onclick="alert('Forgot password flow simulated. Contact admin.')">Forgot password?</a>
              </div>

              <div class="row">
                <button class="btn primary" type="submit">Login</button>
                <button class="btn ghost" type="button" onclick="document.getElementById('quickTrackInput').focus()">Track shortcut</button>
              </div>

              <p id="loginMsg" class="muted small"><?php echo $loginMsg; ?></p>
            </form>
          </div>

          <div id="signupTab" class="tab-panel">
            <form method="post">
              <input type="hidden" name="action" value="signup">
              <label class="field"><span>Full name</span>
                <input type="text" id="signupName" name="signupName" placeholder="Your full name" required>
              </label>

              <label class="field"><span>Email</span>
                <input type="email" id="signupEmail" name="signupEmail" placeholder="you@example.com" required>
              </label>

              <input type="hidden" name="signupRole" value="customer">
            
              <label class="field"><span>Password</span>
                <input type="password" id="signupPass" name="signupPass" placeholder="Create a password" required>
              </label>

              <div class="row">
                <button class="btn primary" type="submit">Create Account</button>
                <button class="btn ghost" type="button" onclick="switchToLogin()">Already have account?</button>
              </div>

              <p id="signupMsg" class="muted small"><?php echo $signupMsg; ?></p>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO — Track. Trust. Tranzio.</small>
  </footer>
</body>
</html>
