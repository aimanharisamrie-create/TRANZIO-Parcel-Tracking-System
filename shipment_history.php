<?php
// shipment_history.php
require_once 'functions.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'customer') {
    header('Location: index.php'); exit;
}

$uid = $_SESSION['user']['id'];
$history = getUserShipments($uid);
$created = isset($_GET['created']) ? true : false;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Shipments — TRANZIO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="header-inner">
      <div class="brand">
        <div class="brand-text">
          <div class="title" style="cursor: pointer;"><a href="user_dashboard.php" style="text-decoration: none; list-style-type: none; color: white;">TRANZIO PARCELLO</a></div>
        </div>
      </div>
      <nav class="top-nav">
        <a href="user_dashboard.php">Dashboard</a>
        <a href="track_parcel.php">Track Parcel</a>
        <a href="shipment_history.php" class="active">My Shipments</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="site-main" style="max-width:1000px;margin:30px auto;">
    <section class="card">
      <h2>My Shipment History</h2>
      <?php if ($created): ?>
        <p class="muted" style="color:green;">Shipment created successfully.</p>
      <?php endif; ?>

      <?php if (empty($history)): ?>
        <p class="muted">You haven't created any shipments yet. <a href="create_shipment.php">Create one now</a>.</p>
      <?php else: ?>
        <table style="width:100%;border-collapse:collapse">
          <thead>
            <tr style="background:#f6fbfb;">
              <th>Tracking</th><th>Branch</th><th>Status</th><th>ETA</th><th>Created</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($history as $h): ?>
            <tr>
              <td><?php echo htmlspecialchars($h['tracking_number']); ?></td>
              <td><?php echo htmlspecialchars($h['branch']); ?></td>
              <td><?php echo htmlspecialchars($h['status']); ?></td>
              <td><?php echo htmlspecialchars($h['estimated_delivery']); ?></td>
              <td><?php echo htmlspecialchars($h['created_at']); ?></td>
              <td>
                <a class="btn ghost" href="track_parcel.php?trackNum=<?php echo urlencode($h['tracking_number']); ?>">View</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>
  <footer class="site-footer">
    <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO</small>
  </footer>
</body>
</html>
