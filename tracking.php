<?php
// tracking.php
require_once 'functions.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$insertMsg = '';
$updateMsg = '';

// ADD NEW PARCEL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'insertParcel') {
    $tn = trim($_POST['trackNum'] ?? '');
    $branch = trim($_POST['branchSelect'] ?? '');
    $state = trim($_POST['stateSelect'] ?? '');
    $email_updates = isset($_POST['emailUpdatesForm']) ? 1 : 0;

    if (!$tn) {
        $insertMsg = "Enter tracking number";
    } else {
        $r = insertParcel($tn, $branch, $state, $email_updates);
        $insertMsg = isset($r['ok']) && $r['ok'] ? "Parcel added." : "Error: " . $r['msg'];
    }
}

// UPDATE EXISTING PARCEL
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'updateParcel') {
    $id = intval($_POST['parcelId'] ?? 0);
    $branch = trim($_POST['branchSelect'] ?? '');
    $tracking = trim($_POST['trackNum'] ?? '');
    $status = trim($_POST['statusSelect'] ?? '');
    $est_date = trim($_POST['estimatedDate'] ?? '');
    $email_updates = isset($_POST['emailUpdatesForm']) ? 1 : 0;

    if (!$id || !$tracking) {
        $updateMsg = "Please fill in both Parcel ID and Tracking Number.";
    } else {
        $r = updateParcel($id, $branch, $tracking, $status, $est_date, $email_updates);
        $updateMsg = $r['msg'];
    }

    // Refresh the parcel list after update
    $parcels = getAllParcels();
} else {
    $parcels = getAllParcels();
}

// HANDLE DELETE IF ADMIN
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        deleteParcel(intval($_GET['delete']));
        header('Location: tracking.php');
        exit;
    }
}

$branches = getBranches();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>TRANZIO — Tracking</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <header class="site-header small">
    <div class="header-inner">
      <div class="brand">
        <img src="logo.png" alt="Tranzio Logo" class="logo" onerror="this.style.display='none'">
        <div class="brand-text">
          <div class="title small-title">TRANZIO PARCELLO</div>
          <div class="subtitle">ParcelTracker – TRANZIO</div>
        </div>
      </div>

      <nav class="top-nav">
        <a href="tracking.php" class="active">Track Parcel</a>
        <a href="status.php">Delivery Status</a>
        <a href="branches.php">Branch List</a>
        <a href="index.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="site-main">

    <!-- Quick Track Section -->
    <section class="hero card">
      <div class="hero-inner">
        <h1>Track your parcel</h1>
        <p class="muted">Quick search or fill the full form to register a parcel.</p>
        <form class="home-quick" onsubmit="return quickTrack(event)">
          <input type="text" id="homeQuickInput" placeholder="e.g. TRZ20251009001" required>
          <button class="btn primary" type="submit">Track Parcel</button>
        </form>
      </div>
    </section>



    <!-- Parcel Table -->
    <section class="card">
      <h2>All Parcels</h2>
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr style="background:#f6fbfb;">
            <th>ID</th>
            <th>Tracking</th>
            <th>Branch</th>
            <th>Status</th>
            <th>ETA</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($parcels)): ?>
            <?php foreach ($parcels as $p): ?>
              <tr>
                <td><?php echo htmlspecialchars($p['id']); ?></td>
                <td><?php echo htmlspecialchars($p['tracking_number']); ?></td>
                <td><?php echo htmlspecialchars($p['branch']); ?></td>
                <td><?php echo htmlspecialchars($p['status']); ?></td>
                <td><?php echo htmlspecialchars($p['estimated_delivery']); ?></td>
                <td>
                  <a class="btn ghost" href="status.php?trackNum=<?php echo urlencode($p['tracking_number']); ?>">View</a>
                  <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a class="btn ghost" href="tracking.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Delete parcel?')">Delete</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" class="muted" style="text-align:center;">No parcels found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="site-footer">
    <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO</small>
  </footer>
</body>
</html>
