<?php
// admin/action.php
require '../config.php';
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php'); exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($action === 'logout') {
    session_unset();
    session_destroy();
    header('Location: login.php'); exit;
}

if (!in_array($action, ['approve','reject']) || !$id) {
    header('Location: dashboard.php'); exit;
}

// update status
$status = $action === 'approve' ? 'Approved' : 'Rejected';
$stmt = $conn->prepare("UPDATE requests SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
$stmt->close();

// If approved: find matching donors and "notify" them & the seeker (simulation)
if ($status === 'Approved') {
    $req = $conn->query("SELECT * FROM requests WHERE id = $id")->fetch_assoc();
    $blood = $conn->real_escape_string($req['required_blood_group']);
    $loc = $conn->real_escape_string($req['location']);

    // Basic matching: same blood group and similar location (LIKE)
    $sql = "SELECT * FROM donors WHERE blood_group = '$blood'";
    if (!empty($loc)) {
        $sql .= " AND location LIKE '%$loc%'";
    }
    $matches = $conn->query($sql);
    $notify = [];

    while ($m = $matches->fetch_assoc()) {
        // simulate notification - write to log
        $msg = sprintf("[%s] Notified donor %s (%s) for request %d\n", date('Y-m-d H:i:s'), $m['name'], $m['contact'], $id);
        file_put_contents(__DIR__ . '/notifications.log', $msg, FILE_APPEND);
        $notify[] = $m;
    }

    // Notify seeker (simulate)
    $seekermsg = sprintf("[%s] Request #%d for %s approved. Contact donors: %d found. Seeker contact: %s\n",
        date('Y-m-d H:i:s'), $id, $req['required_blood_group'], count($notify), $req['contact']);
    file_put_contents(__DIR__ . '/notifications.log', $seekermsg, FILE_APPEND);
}

header('Location: dashboard.php');
exit;
