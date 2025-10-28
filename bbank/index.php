<?php
session_start();
require 'config.php';

// Handle fulfill action (admin only)
if (isset($_GET['fulfill']) && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $id = intval($_GET['fulfill']);
    $conn->query("UPDATE requests SET fulfilled = 1 WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Fetch donors
$donors = $conn->query("SELECT * FROM donors ORDER BY created_at DESC");

// Fetch requests
$requests = $conn->query("SELECT * FROM requests ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Blood Donation System</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h1>Blood Donation Management System</h1>
    <nav>
      <a href="donor_register.php">Donor Registration</a> |
      <a href="search.php">Search Donor</a> |
      <a href="request_blood.php">Request Blood</a> |
      <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
        <strong>Welcome, <?=htmlspecialchars($_SESSION['admin_user'])?></strong> |
        <a href="admin/logout.php">Logout</a>
      <?php else: ?>
        <a href="admin/login.php">Admin Login</a>
      <?php endif; ?>
    </nav>

    <h2>Registered Donors</h2>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Blood Group</th>
          <th>Location</th>
          <th>Contact</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($d = $donors->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($d['name'])?></td>
            <td><?=htmlspecialchars($d['age'])?></td>
            <td><?=htmlspecialchars($d['gender'])?></td>
            <td><?=htmlspecialchars($d['blood_group'])?></td>
            <td><?=htmlspecialchars($d['location'])?></td>
            <td><?=htmlspecialchars($d['contact'])?></td>
            <td><?=htmlspecialchars($d['email'])?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <h2>Blood Requests</h2>
    <table>
      <thead>
        <tr>
          <th>Patient</th>
          <th>Blood Group</th>
          <th>Location</th>
          <th>Contact</th>
          <th>Reason</th>
          <th>Status</th>
          <th>Fulfilled?</th>
          <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <th>Action</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $requests->fetch_assoc()): ?>
          <tr>
            <td><?=htmlspecialchars($r['patient_name'])?></td>
            <td><?=htmlspecialchars($r['required_blood_group'])?></td>
            <td><?=htmlspecialchars($r['location'])?></td>
            <td><?=htmlspecialchars($r['contact'])?></td>
            <td><?=htmlspecialchars($r['reason'])?></td>
            <td><?=htmlspecialchars($r['status'])?></td>
            <td><?=$r['fulfilled'] ? '✅ Yes' : '❌ No'?></td>
            <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
              <td>
                <?php if(!$r['fulfilled']): ?>
                  <a href="index.php?fulfill=<?=$r['id']?>">Mark Fulfilled</a>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
            <?php endif; ?>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
