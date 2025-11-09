<?php
require_once 'functions.php';
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'customer') {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_id = intval($_POST['branch'] ?? 0);
    $state = trim($_POST['state'] ?? '');

    // Fetch branch info
    $stmt = $mysqli->prepare("SELECT branch_name, branch_code FROM branches WHERE id = ?");
    $stmt->bind_param("i", $branch_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $branchData = $res->fetch_assoc();
    $stmt->close();

    if (!$branchData) {
        $errors[] = 'Invalid branch selected.';
    } else {
        $branch_name = $branchData['branch_name'];
        $trackingNumber = "TRZ" . date("Y") . strtoupper($branchData['branch_code']) . mt_rand(1000, 9999);
    }

    $sender = [
        'name' => trim($_POST['sender_name'] ?? ''),
        'phone' => trim($_POST['sender_phone'] ?? ''),
        'address' => trim($_POST['sender_address'] ?? '')
    ];

    $receiver = [
        'name' => trim($_POST['receiver_name'] ?? ''),
        'phone' => trim($_POST['receiver_phone'] ?? ''),
        'address' => trim($_POST['receiver_address'] ?? '')
    ];

    $parcel = [
        'tracking_number' => $trackingNumber,
        'branch' => $branch_name,
        'state' => $state,
        'weight' => trim($_POST['weight'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'estimated_delivery' => trim($_POST['estimated_delivery'] ?? ''),
        'email_updates' => isset($_POST['email_updates']) ? 1 : 0,
        'status' => 'Label Created'
    ];

    if (empty($errors)) {
        // Insert parcel first
        $parcel_id = insertParcel(
            branch: $branch_name,
            status: $parcel['status'],
            est_date:$parcel['estimated_delivery'],
            email_updates: $parcel['email_updates'], 
        );

        if (!$parcel_id) {
            $errors[] = 'Failed to create parcel record.';
        } else {
            $parcel['parcel_id'] = $parcel_id;
            $r = createShipment($_SESSION['user']['id'], $sender, $receiver, $parcel);
            if ($r['ok']) {
                header('Location: shipment_history.php?created=1');
                exit;
            } else {
                $errors[] = 'Failed to create shipment: ' . htmlspecialchars($r['msg']);
            }
        }
    }
}

// Fetch branches for form
$branches = getBranches();
$states = ['Johor','Kedah','Kelantan','Melaka','Negeri Sembilan','Pahang','Perak','Perlis','Penang','Sabah','Sarawak','Selangor','Terengganu','Kuala Lumpur','Putrajaya','Labuan'];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Create Shipment — TRANZIO</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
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
                <a href="track_parcel.php">Track Parcel</a>
                <a href="shipment_history.php">My Shipments</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="site-main" style="max-width:900px;margin:30px auto;">
        <section class="card">
            <h2>Create Shipment</h2>
            <?php if (!empty($errors)): ?>
                <div class="muted small" style="color:red">
                    <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <h3>Sender Info</h3>
                <label class="field"><span>Name</span>
                    <input type="text" name="sender_name" required>
                </label>
                <label class="field"><span>Phone</span>
                    <input type="text" name="sender_phone">
                </label>
                <label class="field"><span>Address</span>
                    <textarea name="sender_address" required></textarea>
                </label>

                <h3>Receiver Info</h3>
                <label class="field"><span>Name</span>
                    <input type="text" name="receiver_name" required>
                </label>
                <label class="field"><span>Phone</span>
                    <input type="text" name="receiver_phone">
                </label>
                <label class="field"><span>Address</span>
                    <textarea name="receiver_address" required></textarea>
                </label>

                <h3>Parcel Info</h3>

                <label class="field"><span>Branch</span>
                    <select name="branch">
                        <option value="">-- choose branch --</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?php echo htmlspecialchars($b['id']); ?>">
                                <?php echo htmlspecialchars($b['branch_name'] . ' (' . $b['state'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="field"><span>State</span>
                    <select name="state">
                        <option value="">-- choose --</option>
                        <?php foreach ($states as $s)
                            echo '<option>' . htmlspecialchars($s) . '</option>'; ?>
                    </select>
                </label>

                <label class="field"><span>Weight</span>
                    <input type="text" name="weight">
                </label>

                <label class="field"><span>Description</span>
                    <textarea name="description"></textarea>
                </label>

                <label class="field"><span>Estimated delivery</span>
                    <input type="date" name="estimated_delivery">
                </label>

                <label class="checkbox-inline"><input type="checkbox" name="email_updates"> Receive email
                    updates</label>

                <div class="row" style="margin-top:12px;">
                    <button class="btn primary" type="submit">Create Shipment</button>
                    <a class="btn ghost" href="user_dashboard.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <small>© <?php echo date('Y'); ?> TRANZIO PARCELLO</small>
    </footer>
</body>

</html>