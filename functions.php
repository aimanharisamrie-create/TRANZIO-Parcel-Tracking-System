<?php
require_once 'db.php';
session_start();

/*==============================
=        SHIPMENT & PARCEL FUNCTIONS
==============================*/


function createShipment($user_id, $sender, $receiver, $parcel)
{
    global $mysqli;

    if (empty($user_id) || empty($parcel['tracking_number']) || empty($parcel['parcel_id'])) {
        return ['ok' => false, 'msg' => 'Missing required fields'];
    }

    $sql = "INSERT INTO shipments (
                id, user_id, tracking_number, branch, state,
                sender_name, sender_phone, sender_address,
                receiver_name, receiver_phone, receiver_address,
                weight, description, status, estimated_delivery, email_updates, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($mysqli, $sql);
    if (!$stmt) return ['ok' => false, 'msg' => mysqli_error($mysqli)];

    $user_id_i = intval($user_id);
    $parcel_id = intval($parcel['parcel_id']);
    $tn = $parcel['tracking_number'];
    $branch = $parcel['branch'] ?? null;
    $state = $parcel['state'] ?? null;

    $s_name = $sender['name'] ?? null;
    $s_phone = $sender['phone'] ?? null;
    $s_address = $sender['address'] ?? null;

    $r_name = $receiver['name'] ?? null;
    $r_phone = $receiver['phone'] ?? null;
    $r_address = $receiver['address'] ?? null;

    $weight = $parcel['weight'] ?? null;
    $desc = $parcel['description'] ?? null;
    $status = $parcel['status'] ?? 'Label Created';
    $eta = !empty($parcel['estimated_delivery']) ? $parcel['estimated_delivery'] : null;
    $email_updates = !empty($parcel['email_updates']) ? 1 : 0;

    mysqli_stmt_bind_param(
        $stmt,
        "iisssssssssssssi",
        $parcel_id,
        $user_id_i,
        $tn,
        $branch,
        $state,
        $s_name,
        $s_phone,
        $s_address,
        $r_name,
        $r_phone,
        $r_address,
        $weight,
        $desc,
        $status,
        $eta,
        $email_updates
    );

    $exec = mysqli_stmt_execute($stmt);
    if (!$exec) {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        return ['ok' => false, 'msg' => $err];
    }

    $insert_id = mysqli_insert_id($mysqli);
    mysqli_stmt_close($stmt);
    return ['ok' => true, 'id' => $insert_id];
}



/**
 * getUserShipments
 * Returns an array of shipments created by $user_id (most recent first).
 */
function getUserShipments($user_id)
{
    global $mysqli;
    $sql = "SELECT * FROM shipments WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = mysqli_prepare($mysqli, $sql);
    if (!$stmt)
        return [];

    $uid = intval($user_id);
    mysqli_stmt_bind_param($stmt, "i", $uid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($res) {
        while ($r = mysqli_fetch_assoc($res))
            $rows[] = $r;
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function generateTrackingNumber($branch_id)
{
    global $mysqli;

    $stmt = mysqli_prepare($mysqli, "SELECT branch_code FROM branches WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $branch_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return null;
    }

    $branch_code = strtoupper($row['branch_code']);
    $randomNumber = mt_rand(1000, 9999);


    return "TRZ" . date("Y") . $branch_code . $randomNumber;
}


// ==============================
// USER FUNCTIONS
// ==============================

/**
 * Register user (with password hashing)
 */
function registerUser($name, $email, $password, $role = 'customer')
{
    global $mysqli;

    // Check duplicate email
    $check = mysqli_prepare($mysqli, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    if (mysqli_stmt_num_rows($check) > 0) {
        mysqli_stmt_close($check);
        return ['ok' => false, 'msg' => 'Email already registered'];
    }
    mysqli_stmt_close($check);

    // Hash password securely
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = mysqli_prepare($mysqli, "INSERT INTO users (`name`, email, `password`, `role`, created_at) VALUES (?, ?, ?, ?, NOW())");
    if (!$stmt)
        return ['ok' => false, 'msg' => mysqli_error($mysqli)];

    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashed, $role);
    $exec = mysqli_stmt_execute($stmt);

    if (!$exec) {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        return ['ok' => false, 'msg' => $err];
    }

    mysqli_stmt_close($stmt);
    return ['ok' => true, 'msg' => 'Registration successful'];
}

/**
 * Login user (email OR username + hashed password)
 */
function loginUser($identifier, $password)
{
    global $mysqli;

    // allow login by either email or username
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM users WHERE email = ? OR name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$user) {
        return ['ok' => false, 'msg' => 'User not found'];
    }

    // Verify password hash
    if (!password_verify($password, $user['password'])) {
        return ['ok' => false, 'msg' => 'Invalid password'];
    }

    // Valid login
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];

    return ['ok' => true, 'role' => $user['role']];
}

/**
 * Logout user
 */
function logoutUser()
{
    session_destroy();
    header("Location: index.php");
    exit;
}



/*==============================
=        BRANCH FUNCTIONS       =
==============================*/

function getBranches()
{
    global $mysqli;
    $query = "SELECT * FROM branches ORDER BY id ASC";
    $result = mysqli_query($mysqli, $query);
    $branches = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $branches[] = $row;
    }
    return $branches;
}

function addBranch($code, $name, $state, $city, $address, $contact)
{
    global $mysqli;
    $query = "INSERT INTO branches (branch_code, branch_name, `state`, city, `address`, phone) VALUES ('$code', '$name', '$state', '$city', '$address', '$contact')";
    mysqli_query($mysqli, $query);
    return mysqli_insert_id($mysqli);
}

function editBranch($id, $name, $address, $contact)
{
    global $mysqli;
    $query = "UPDATE branches SET name='$name', address='$address', contact='$contact' WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

function deleteBranch($id)
{
    global $mysqli;
    $query = "DELETE FROM branches WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

/*==============================
=         USER MANAGEMENT      =
==============================*/

function getUsers()
{
    global $mysqli;
    $result = mysqli_query($mysqli, "SELECT * FROM users ORDER BY id DESC");
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    return $users;
}

function addUser($name, $email, $role)
{
    global $mysqli;
    $query = "INSERT INTO users (name, email, role) VALUES ('$name', '$email', '$role')";
    mysqli_query($mysqli, $query);
    return mysqli_insert_id($mysqli);
}

function editUser($id, $name, $email, $role)
{
    global $mysqli;
    $query = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

function deleteUser($id)
{
    global $mysqli;
    $query = "DELETE FROM users WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

/*==============================
=        COURIER MANAGEMENT    =
==============================*/

function getCouriers()
{
    global $mysqli;
    $result = mysqli_query($mysqli, "SELECT * FROM couriers ORDER BY id DESC");
    $couriers = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $couriers[] = $row;
    }
    return $couriers;
}

function addCourier($name, $email, $status)
{
    global $mysqli;
    $query = "INSERT INTO couriers (name, email, status) VALUES ('$name', '$email', '$status')";
    mysqli_query($mysqli, $query);
    return mysqli_insert_id($mysqli);
}

function editCourier($id, $name, $email, $status)
{
    global $mysqli;
    $query = "UPDATE couriers SET name='$name', email='$email', status='$status' WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

function deleteCourier($id)
{
    global $mysqli;
    $query = "DELETE FROM couriers WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

/*==============================
=       PARCEL MANAGEMENT     =
==============================*/

function insertParcel($branch,  $status = 'Label Created', $est_date = null,  $email_updates = 0)
{
    global $mysqli;
    if (!$est_date) {
        $days = rand(1, 10);
        $est_date = date('Y-m-d', strtotime("+$days days"));
    }

    $query = "INSERT INTO parcels (branch, `status`, estimated_delivery, email_updates, created_at)
              VALUES (?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $branch, $status, $est_date, $email_updates);
    mysqli_stmt_execute($stmt);
    $parcel_id = mysqli_insert_id($mysqli);
    mysqli_stmt_close($stmt);
    return $parcel_id;
}


function updateParcel($id, $branch, $tracking, $status, $est_date, $email_updates)
{
    global $mysqli;

    // Basic validation
    if (empty($id)) {
        return ['ok' => false, 'msg' => 'Parcel ID is required.'];
    }

    // Start transaction (so both updates happen together)
    mysqli_begin_transaction($mysqli);

    try {
        // Update parcel info
        $sql_parcel = "UPDATE parcels 
                       SET branch = ?, status = ?, estimated_delivery = ?, email_updates = ?
                       WHERE id = ?";
        $stmt1 = mysqli_prepare($mysqli, $sql_parcel);
        mysqli_stmt_bind_param($stmt1, "sssii", $branch, $status, $est_date, $email_updates, $id);
        mysqli_stmt_execute($stmt1);

        // Update shipment tracking number
        $sql_ship = "UPDATE shipments 
                     SET tracking_number = ?, status = ?
                     WHERE id = ?";
        $stmt2 = mysqli_prepare($mysqli, $sql_ship);
        mysqli_stmt_bind_param($stmt2, "ssi", $tracking, $status, $id);
        mysqli_stmt_execute($stmt2);

        // ✅ Commit transaction
        mysqli_commit($mysqli);

        mysqli_stmt_close($stmt1);
        mysqli_stmt_close($stmt2);

        return ['ok' => true, 'msg' => 'Parcel and shipment updated successfully.'];
    } catch (Exception $e) {
        mysqli_rollback($mysqli);
        return ['ok' => false, 'msg' => 'Database error: ' . $e->getMessage()];
    }
}


function getAllParcels()
{
    global $mysqli;
    $sql = "SELECT 
            p.id,
            s.id,
            p.branch,
            p.status,
            p.estimated_delivery,
            s.tracking_number,
            s.receiver_name AS receiver_name,
            s.receiver_address AS receiver_address
        FROM parcels p
        LEFT JOIN shipments s ON p.id = s.id
        ORDER BY p.id ASC";

    $result = $mysqli->query($sql);
    if (!$result) {
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}



function deleteParcel($id)
{
    global $mysqli;
    $query = "DELETE FROM parcels WHERE id='$id'";
    mysqli_query($mysqli, $query);
    return true;
}

function getParcelByTracking($tracking)
{
    global $mysqli;
    $query = "SELECT shipments.*, users.name AS courier_name, users.email AS courier_email
              FROM shipments
              LEFT JOIN users ON shipments.id = users.id
              WHERE tracking_number = '$tracking'
              LIMIT 1";
    $result = mysqli_query($mysqli, $query);
    return mysqli_fetch_assoc($result);
}
?>