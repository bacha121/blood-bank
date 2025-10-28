<?php
// donor_register.php
require 'config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and basic validate
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $blood_group = strtoupper(trim($_POST['blood_group']));
    $location = trim($_POST['location']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($blood_group) || empty($contact)) {
        $error = 'Please fill required fields (Name, Blood Group, Contact).';
    } else {
        $stmt = $conn->prepare("INSERT INTO donors (name, age, gender, blood_group, location, contact, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssss", $name, $age, $gender, $blood_group, $location, $contact, $email);
        if ($stmt->execute()) {
            $success = 'Thank you for registering as a donor.';
        } else {
            $error = 'Error saving donor: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Donor Registration</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h2>Donor Registration</h2>

    <?php if($success): ?><div class="success"><?=$success?></div><?php endif;?>
    <?php if($error): ?><div class="error"><?=$error?></div><?php endif;?>

    <form method="post" action="">
      <label>Name (required)</label>
      <input type="text" name="name" required>

      <label>Age</label>
      <input type="number" name="age" min="16" max="100">

      <label>Gender</label>
      <select name="gender">
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>

      <label>Blood Group (required, e.g., A+, O-)</label>
      <input type="text" name="blood_group" required>

      <label>Location</label>
      <input type="text" name="location">

      <label>Contact Number (required)</label>
      <input type="text" name="contact" required>

      <label>Email</label>
      <input type="email" name="email">

      <button type="submit">Register</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
  </div>
</body>
</html>
