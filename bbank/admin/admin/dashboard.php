<?php
// admin/dashboard.php
require '../config.php';
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php'); exit;
}

// Fetch donors
$donor_q = $conn->query("SELECT * FROM donors ORDER BY created_at DESC");

// Fetch requests
$req_q = $conn->query("SELECT * FROM requests ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h2>Admin Dashboard</h2>
    <p><a href="action.php?action=logout" class="danger">Logout</a></p>

    <section>
      <h3>Donors</h3>
      <table>
        <thead><tr><th>Name</th><th>Blood</th><th>Location</th><th>Contact</th><th>Added</th></tr></thead>
        <tbody>
        <?php while ($d = $donor_q->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($d['name'])?></td>
            <td><?=htmlspecialchars($d['blood_group'])?></td>
            <td><?=htmlspecialchars($d['location'])?></td>
            <td><?=htmlspecialchars($d['contact'])?></td>
            <td><?=htmlspecialchars($d['created_at'])?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </section>

    <section>
      <h3>Blood Requests</h3>
      <table>
        <thead><tr><th>Patient</th><th>Blood</th><th>Location</th><th>Contact</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($r = $req_q->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($r['patient_name'])?></td>
            <td><?=htmlspecialchars($r['required_blood_group'])?></td>
            <td><?=htmlspecialchars($r['location'])?></td>
            <td><?=htmlspecialchars($r['contact'])?></td>
            <td><?=htmlspecialchars($r['reason'])?></td>
            <td><?=htmlspecialchars($r['status'])?></td>
            <td>
              <?php if($r['status'] == 'Pending'): ?>
                <a href="action.php?action=approve&id=<?=$r['id']?>">Approve</a> |
                <a href="action.php?action=reject&id=<?=$r['id']?>">Reject</a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </section>

    <section>
      <h3>Notification Log (simulation)</h3>
      <pre style="background:#f7f7f7;padding:10px;max-height:200px;overflow:auto;">
<?php
$logfile = __DIR__ . '/notifications.log';
if (file_exists($logfile)) {
    echo htmlspecialchars(file_get_contents($logfile));
} else {
    echo "No notifications logged yet.";
}
?>
      </pre>
    </section>

    <p><a href="../index.php">Back to Home</a></p>
  </div>
</body>
</html>
