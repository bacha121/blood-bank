<?php
// request_blood.php
require 'config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = trim($_POST['patient_name']);
    $required_blood_group = strtoupper(trim($_POST['required_blood_group']));
    $location = trim($_POST['location']);
    $contact = trim($_POST['contact']);
    $reason = trim($_POST['reason']);

    if (empty($patient_name) || empty($required_blood_group) || empty($contact)) {
        $error = 'Please fill required fields (Patient Name, Required Blood Group, Contact).';
    } else {
        $stmt = $conn->prepare("INSERT INTO requests (patient_name, required_blood_group, location, contact, reason) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $patient_name, $required_blood_group, $location, $contact, $reason);
        if ($stmt->execute()) {
            $success = 'Your request is submitted and pending admin approval.';

            // Notify admin - SIMULATION: write to a file or you could use mail()
            // We'll append to a local log file for simulation:
            $log = sprintf("[%s] New request: %s | Blood: %s | Location: %s | Contact: %s\n",
                date('Y-m-d H:i:s'), $patient_name, $required_blood_group, $location, $contact);
            file_put_contents(__DIR__ . '/admin/notifications.log', $log, FILE_APPEND);
        } else {
            $error = 'Error saving request: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Request Blood</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h2>Request Blood</h2>

    <?php if($success): ?><div class="success"><?=$success?></div><?php endif;?>
    <?php if($error): ?><div class="error"><?=$error?></div><?php endif;?>

    <form method="post" action="">
      <label>Patient Name (required)</label>
      <input type="text" name="patient_name" required>

      <label>Required Blood Group (required)</label>
      <input type="text" name="required_blood_group" required placeholder="e.g., O-">

      <label>Location</label>
      <input type="text" name="location">

      <label>Contact Info (required)</label>
      <input type="text" name="contact" required>

      <label>Reason</label>
      <textarea name="reason"></textarea>

      <button type="submit">Submit Request</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
  </div>
</body>
</html>
