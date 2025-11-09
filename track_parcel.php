<?php
require_once 'functions.php';

$parcel = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['trackNum'])) {
    $tracking = trim($_GET['trackNum']);
    if (!empty($tracking)) {
        $parcel = getParcelByTracking($tracking);
        if (!$parcel) {
            $message = "❌ Tracking number not found. Please check and try again.";
        }
    } else {
        $message = "Please enter a tracking number.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parcel Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <div class="brand-text">
                    <div class="title" style="cursor: pointer;"><a href="user_dashboard.php"
                            style="text-decoration: none; list-style-type: none; color: white;">TRANZIO PARCELLO</a>
                    </div>
                </div>
            </div>
            <nav class="top-nav">
                <a href="user_dashboard.php">Dashboard</a>
                <a href="track_parcel.php" class="active">Track Parcel</a>
                <a href="shipment_history.php">My Shipments</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>


<div style="max-width:700px; margin:50px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
    <h2 style="text-align:center;">📦 Parcel Tracking Status</h2>
    <form method="get" style="display:flex; gap:10px; justify-content:center; margin-top:20px;">
        <input type="text" name="trackNum" placeholder="Enter tracking number..." required
               style="flex:1; padding:10px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" style="background:#009688; color:white; border:none; border-radius:5px; padding:10px 20px;">Track</button>
    </form>

    <?php if ($message): ?>
        <p style="text-align:center; color:red; margin-top:20px;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($parcel): ?>
        <div style="margin-top:30px; padding:20px; border:1px solid #ddd; border-radius:10px;">
            <h3>Parcel Details</h3>
            <p><strong>Tracking Number:</strong> <?= htmlspecialchars($parcel['tracking_number']) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($parcel['status']) ?></p>
            <p><strong>Current Branch:</strong> <?= htmlspecialchars($parcel['branch']) ?></p>
            <p><strong>State:</strong> <?= htmlspecialchars($parcel['state']) ?></p>
            <p><strong>Estimated Delivery:</strong> <?= htmlspecialchars($parcel['estimated_delivery']) ?></p>

            <?php if (!empty($parcel['courier_name'])): ?>
                <hr>
                <h4>Courier Information</h4>
                <p><strong>Name:</strong> <?= htmlspecialchars($parcel['courier_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($parcel['courier_email']) ?></p>
            <?php else: ?>
                <p><em>No courier assigned yet.</em></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
