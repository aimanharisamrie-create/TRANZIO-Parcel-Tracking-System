<?php
require_once 'functions.php';

// Ensure only couriers can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'courier') {
  header('Location: index.php');
  exit;
}

$courier_id = $_SESSION['user']['id'];
$infoMsg = '';
$errorMsg = '';

/* ==============================
   HANDLE STATUS UPDATE
   ============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'updateStatus') {
  $parcel_id = intval($_POST['parcel_id']);
  $new_status = trim($_POST['new_status']);
  $tracking_number = trim($_POST['tracking_number']);
  $old_branch = trim($_POST['branch']);

  // Smart branch auto-update
  $branchMap = [
    'Label Created' => 'Customer Local Branch',
    'Picked Up' => 'Origin Branch',
    'In Transit' => 'Central Sorting Hub',
    'Arrived at Sorting Hub' => 'Destination Branch',
    'Out Of Delivery' => 'Local Delivery Hub',
    'Delivered' => 'Recipient’s Address'
  ];
  $new_branch = $branchMap[$new_status] ?? $old_branch;

  if ($parcel_id > 0 && $new_status !== '') {
    $today = date('Y-m-d');
    $update = updateParcel($parcel_id, $old_branch, $tracking_number, $new_status, $today, 0);
    if ($update['ok']) {
      $infoMsg = "Parcel #$tracking_number updated to <strong>$new_status</strong> at <strong>$old_branch</strong>.";
    } else {
      $errorMsg = $update['msg'];
    }
  } else {
    $errorMsg = "Invalid update request.";
  }
}

/* ==============================
   FETCH COURIER PARCELS
   ============================== */
$parcels = getAllParcels(); // adjust if you add courier-specific filtering later
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Courier Dashboard — TRANZIO PARCELLO</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .table-list {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    .table-list th,
    .table-list td {
      padding: 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }

    .modal-bg {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    .modal {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 350px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .modal h3 {
      margin-top: 0;
    }

    .btn {
      background: #2b6eff;
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }

    .btn.ghost {
      background: #f1f1f1;
      color: #333;
    }

    .close-btn {
      background: #ccc;
      color: #000;
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <header class="site-header small">
    <div class="header-inner">
      <div class="brand">
        <img src="logo.png" alt="Tranzio Logo" class="logo" onerror="this.style.display='none'">
        <div class="brand-text">
          <div class="title">TRANZIO PARCELLO</div>
          <div class="subtitle">Courier Dashboard</div>
        </div>
      </div>
      <nav class="top-nav">
        <a href="courier.php" class="active">Dashboard</a>
        <a href="logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="site-main" style="max-width:1200px;margin:30px auto;">
    <h2>Your Assigned Parcels</h2>
    <?php if ($infoMsg): ?>
      <div style="background:#e6ffed;padding:10px;border:1px solid #bdecc6;border-radius:6px;margin-bottom:12px;">
        <?php echo $infoMsg; ?></div><?php endif; ?>
    <?php if ($errorMsg): ?>
      <div
        style="background:#fff0f0;padding:10px;border:1px solid #f5c2c2;border-radius:6px;margin-bottom:12px;color:#a33;">
        <?php echo $errorMsg; ?></div><?php endif; ?>

    <table class="table-list">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tracking Number</th>
          <th>Receiver</th>
          <th>Address</th>
          <th>Branch</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($parcels)): ?>
          <?php foreach ($parcels as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['id']) ?></td>
              <td><?= htmlspecialchars($p['tracking_number']) ?></td>
              <td><?= htmlspecialchars($p['receiver_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($p['receiver_address'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($p['branch']) ?></td>
              <td><?= htmlspecialchars($p['status']) ?></td>
              <td>
                <button class="btn"
                  onclick="openModal(<?= $p['id'] ?>, '<?= htmlspecialchars($p['tracking_number']) ?>', '<?= htmlspecialchars($p['branch']) ?>', '<?= htmlspecialchars($p['status']) ?>')">
                  Update
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7">No parcels assigned.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

  <footer class="site-footer">
    <small>© <?= date('Y') ?> TRANZIO PARCELLO</small>
  </footer>

  <!-- Modal -->
  <div class="modal-bg" id="statusModal">
    <div class="modal">
      <h3>Confirm Status Update</h3>
      <form method="post">
        <input type="hidden" name="action" value="updateStatus">
        <input type="hidden" name="parcel_id" id="modalParcelId">
        <input type="hidden" name="tracking_number" id="modalTracking">
        <input type="hidden" name="branch" id="modalBranch">

        <p>Current status: <strong id="currentStatus"></strong></p>
        <div class="form-field">
          <label>Next Stage</label>
          <select name="new_status" id="nextStatus" required>
            <option value="">-- Select Next Stage --</option>
            <option>Label Created</option>
            <option>Picked Up</option>
            <option>In Transit</option>
            <option>Arrived at Sorting Hub</option>
            <option>Out Of Delivery</option>
            <option>Delivered</option>
          </select>
        </div>
        <div style="margin-top:15px;display:flex;gap:10px;justify-content:flex-end;">
          <button type="button" class="close-btn" onclick="closeModal()">Cancel</button>
          <button type="submit" class="btn">Confirm</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const modalBg = document.getElementById('statusModal');
    const modalParcelId = document.getElementById('modalParcelId');
    const modalTracking = document.getElementById('modalTracking');
    const modalBranch = document.getElementById('modalBranch');
    const currentStatus = document.getElementById('currentStatus');
    const nextStatus = document.getElementById('nextStatus');

    function openModal(id, tracking, branch, status) {
      modalBg.style.display = 'flex';
      modalParcelId.value = id;
      modalTracking.value = tracking;
      modalBranch.value = branch;
      currentStatus.textContent = status;

      // auto-select next logical stage
      const stages = ["Label Created", "Picked Up", "In Transit", "Arrived at Sorting Hub", "Out Of Delivery", "Delivered"];
      const index = stages.indexOf(status);
      nextStatus.value = stages[index + 1] || "";
    }

    function closeModal() {
      modalBg.style.display = 'none';
    }

    window.onclick = function (e) {
      if (e.target === modalBg) closeModal();
    }
  </script>
</body>

</html>