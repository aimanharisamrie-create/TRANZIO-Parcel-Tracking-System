<?php
require_once 'functions.php';

// access control: only admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$infoMsg = '';
$errorMsg = '';

// === HANDLE ACTIONS ===

// Delete parcel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteParcel') {
    $id = intval($_POST['parcel_id']);
    if ($id > 0) {
        deleteParcel($id);
        $infoMsg = "Parcel #$id deleted.";
    } else {
        $errorMsg = "Invalid parcel ID.";
    }
}

// Add or edit branch
// Add or edit branch
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // === Add branch ===
    if ($_POST['action'] === 'addBranch') {
        $bcode = trim($_POST['branch_code'] ?? '');
        $bname = trim($_POST['branch_name'] ?? '');
        $bstate = trim($_POST['state'] ?? '');
        $bcity = trim($_POST['city'] ?? '');
        $baddr = trim($_POST['branch_address'] ?? '');
        $bcontact = trim($_POST['branch_contact'] ?? '');

        if ($bname === '' || $bcode === '') {
            $errorMsg = "Branch code and name required.";
        } else {
            addBranch($bcode, $bname, $bstate, $bcity, $baddr, $bcontact);
            $infoMsg = "Branch added successfully.";
        }
    }

    // === Delete branch ===
    elseif ($_POST['action'] === 'deleteBranch') {
        $id = intval($_POST['branch_id'] ?? 0);
        if ($id > 0) {
            deleteBranch($id);
            $infoMsg = "Branch deleted.";
        } else {
            $errorMsg = "Invalid branch ID.";
        }
    }


    // if ($_POST['action'] === 'editBranch') {
    //     $id = intval($_POST['branch_id']);
    //     $bname = trim($_POST['branch_name']);
    //     $baddr = trim($_POST['branch_address']);
    //     $bcontact = trim($_POST['branch_contact']);

    //     if ($id > 0 && $bname !== '') {
    //         editBranch($id, $bname, $baddr, $bcontact);
    //         $infoMsg = "Branch updated.";
    //     } else {
    //         $errorMsg = "Invalid branch details.";
    //     }
    // }

}

// Delivery status check
$delivery_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkDelivery') {
    $tn = trim($_POST['trackNum']);
    if ($tn !== '') {
        $delivery_result = getParcelByTracking($tn);
        if (!$delivery_result) $errorMsg = "No parcel found for tracking number: $tn";
    } else {
        $errorMsg = "Enter a tracking number.";
    }
}

// Load data
$parcels = getAllParcels();
$branches = getBranches();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin — TRANZIO PARCELLO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .admin-tabs { display:flex; gap:12px; margin-bottom:18px; }
    .admin-tabs button { background:transparent; border:0; padding:8px 12px; cursor:pointer; font-weight:600; }
    .admin-tabs button.active { background:#fff; border-radius:8px; box-shadow:0 2px 6px rgba(255, 255, 255, 1); }
    .tab-panel { display:none; }
    .tab-panel.active { display:block; }
    .tab-btn {color: white;}
    .table-list { width:100%; border-collapse:collapse; }
    .table-list th, .table-list td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    .form-field { display:flex; flex-direction:column; margin-bottom:8px; }
    .form-field input, .form-field textarea { padding:8px; border:1px solid #ccc; border-radius:6px; }
  </style>
</head>
<body>
  <header class="site-header small">
    <div class="header-inner">
      <div class="brand">
        <img src="logo.png" alt="Tranzio Logo" class="logo" onerror="this.style.display='none'">
        <div class="brand-text">
          <div class="title small-title">TRANZIO PARCELLO</div>
          <div class="subtitle">ParcelTracker – ADMIN</div>
        </div>
      </div>
      <nav class="top-nav">
        <button class="tab-btn active" data-tab="tab-track">Track Parcels</button>
        <button class="tab-btn" data-tab="tab-status">Delivery Status</button>
        <button class="tab-btn" data-tab="tab-branch">Branch List</button>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="site-main" style="max-width:1200px;margin:20px auto;">
    <?php if ($infoMsg): ?><div style="background:#e6ffed;padding:10px;border:1px solid #bdecc6;border-radius:6px;margin-bottom:12px;"><?php echo htmlspecialchars($infoMsg); ?></div><?php endif; ?>
    <?php if ($errorMsg): ?><div style="background:#fff0f0;padding:10px;border:1px solid #f5c2c2;border-radius:6px;margin-bottom:12px;color:#a33;"><?php echo htmlspecialchars($errorMsg); ?></div><?php endif; ?>

    <!-- Track Parcels -->
    <section id="tab-track" class="tab-panel active card">
      <h2>All Parcels</h2>
      <p class="muted">Admin can view or delete parcels here.</p>
      <div style="overflow-x:auto;">
        <table class="table-list">
          <thead>
            <tr><th>ID</th><th>Tracking</th><th>Branch</th><th>Status</th><th>ETA</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($parcels as $p): ?>
              <tr>
                <td><?= htmlspecialchars($p['id']) ?></td>
                <td><?= htmlspecialchars($p['tracking_number']) ?></td>
                <td><?= htmlspecialchars($p['branch']) ?></td>
                <td><?= htmlspecialchars($p['status']) ?></td>
                <td><?= htmlspecialchars($p['estimated_delivery']) ?></td>
                <td>
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="deleteParcel">
                    <input type="hidden" name="parcel_id" value="<?= $p['id'] ?>">
                    <button class="btn ghost" onclick="return confirm('Delete this parcel?')">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Delivery Status -->
    <section id="tab-status" class="tab-panel card">
      <h2>Delivery Status</h2>
      <form method="post">
        <input type="hidden" name="action" value="checkDelivery">
        <div class="form-field">
          <label>Tracking Number</label>
          <input type="text" name="trackNum" placeholder="Enter tracking number..." required>
        </div>
        <input type="submit" value="Check Status" class="btn primary">
      </form>

      <?php if ($delivery_result): ?>
        <div style="margin-top:15px;padding:10px;border:1px solid #ddd;border-radius:8px;">
          <strong><?= htmlspecialchars($delivery_result['tracking_number']) ?></strong><br>
          <p>Status: <?= htmlspecialchars($delivery_result['status']) ?></p>
          <p>Branch: <?= htmlspecialchars($delivery_result['branch']) ?></p>
          <p>ETA: <?= htmlspecialchars($delivery_result['estimated_delivery']) ?></p>
        </div>
      <?php endif; ?>
    </section>

    <!-- Branch Management -->
    <section id="tab-branch" class="tab-panel card">
      <h2>Manage Branches</h2>
      <form method="post">
        <input type="hidden" name="action" value="addBranch">
        <div class="form-field"><label>Branch Code (TRZ01..)</label><input type="text" name="branch_code" required></div>
        <div class="form-field"><label>Branch Name</label><input type="text" name="branch_name" required></div>
        <div class="form-field"><label>State</label><input type="text" name="state" required></div>
        <div class="form-field"><label>City</label><input type="text" name="city" required></div>
        <div class="form-field"><label>Address</label><textarea name="branch_address"></textarea></div>
        <div class="form-field"><label>Contact</label><input type="text" name="branch_contact"></div>
        <input type="submit" value="Add Branch" class="btn primary">
      </form>

      <h3 style="margin-top:20px;">Existing Branches</h3>
      <table class="table-list">
        <thead><tr><th>Branch Code</th><th>Name</th><th>State</th><th>City</th><th>Address</th><th>Contact</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($branches as $b): ?>
            <tr>
              <td><?= htmlspecialchars($b['branch_code']) ?></td>
              <td><?= htmlspecialchars($b['branch_name']) ?></td>
              <td><?= htmlspecialchars($b['state']) ?></td>
              <td><?= htmlspecialchars($b['city']) ?></td>
              <td><?= htmlspecialchars($b['address']) ?></td>
              <td><?= htmlspecialchars($b['phone']) ?></td>
              <td>
                <form method="post" style="display:inline;">
                  <input type="hidden" name="action" value="deleteBranch">
                  <input type="hidden" name="branch_id" value="<?= $b['id'] ?>">
                  <button class="btn ghost" onclick="return confirm('Delete this branch?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="site-footer">
    <small>© <?= date('Y') ?> TRANZIO PARCELLO</small>
  </footer>

<script>
  // Tab switching
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById(btn.dataset.tab).classList.add('active');
    

      sessionStorage.setItem('activeTab', btn.dataset.tab);
    
    });
  });

  // Restore last active tab after page reload
  window.addEventListener('load', () => {
    const lastTab = sessionStorage.getItem('activeTab');
    if (lastTab) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      const activeBtn = document.querySelector(`.tab-btn[data-tab="${lastTab}"]`);
      const activePanel = document.getElementById(lastTab);
      if (activeBtn && activePanel) {
        activeBtn.classList.add('active');
        activePanel.classList.add('active');
      }
    }
  });
  
</script>
</body>
</html>
