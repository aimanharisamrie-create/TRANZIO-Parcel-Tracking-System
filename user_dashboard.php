<?php
// user_dashboard.php
require_once 'functions.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'customer') {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Dashboard — TRANZIO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        <div class="brand-text">
          <div class="title" style="cursor: pointer;"><a href="user_dashboard.php" style="text-decoration: none; list-style-type: none; color: white;">TRANZIO PARCELLO</a></div>
        </div>
      </div>
      <nav class="top-nav">
        <a href="user_dashboard.php" class="active">Dashboard</a>
        <a href="track_parcel.php">Track Parcel</a>
        <a href="shipment_history.php">My Shipments</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="auth-container">
    <section class="card">
      <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
      <p class="muted">Create a new shipment or view your past shipments.</p>

      <div style="margin-top:18px;">
        <a class="btn primary" href="create_shipment.php">Create Shipment Now</a>
        <a class="btn ghost" href="shipment_history.php">View My Shipment History</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO</small>
  </footer>
</body>
</html>
