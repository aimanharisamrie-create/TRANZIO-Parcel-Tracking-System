<?php
// branches.php
require_once 'functions.php';

// Fetch all branches as array
$branches = getBranches();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>TRANZIO — Branch List</title>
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
        <a href="tracking.php">Track Parcel</a>
        <a href="status.php">Delivery Status</a>
        <a href="branches.php" class="active">Branch List</a>
        <a href="index.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <section class="card branches-card">
      <h2>Branches — All State & Federal Territories</h2>
      <p class="muted">Click View to simulate more details.</p>

      <div class="branch-grid">

        <?php if (!empty($branches)): ?>
          <?php foreach ($branches as $b): ?>
            <div class="branch-card">
              <h4><?php echo htmlspecialchars($b['branch_name']); ?></h4>
              <p class="muted"><strong>State:</strong> <?php echo htmlspecialchars($b['state']); ?></p>
              <p class="muted"><strong>City:</strong> <?php echo htmlspecialchars($b['city']); ?></p>
              <p class="muted"><?php echo nl2br(htmlspecialchars($b['address'])); ?></p>
              <p><strong>Phone:</strong> <?php echo htmlspecialchars($b['phone']); ?></p>
              <p><strong>Code:</strong> <?php echo htmlspecialchars($b['branch_code']); ?></p>
              <p>
                <button class="btn primary" 
                  onclick="alert('<?php echo addslashes($b['branch_name'] . '\n' . $b['address'] . '\n' . $b['phone']); ?>')">
                  View
                </button>
              </p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="muted">No branches found.</p>
        <?php endif; ?>

      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO</small>
  </footer>
</body>
</html>
