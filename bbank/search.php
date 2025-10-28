<?php
// search.php
require 'config.php';

$blood = isset($_GET['blood']) ? strtoupper(trim($_GET['blood'])) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';

$query = "SELECT * FROM donors WHERE 1=1";
$params = [];
$types = '';

if ($blood !== '') {
    $query .= " AND blood_group = ?";
    $params[] = $blood;
    $types .= 's';
}
if ($location !== '') {
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
    $types .= 's';
}
$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Search Donor</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h2>Search Donor</h2>

    <form method="get" action="">
      <label>Blood Group</label>
      <input type="text" name="blood" value="<?=htmlspecialchars($blood)?>" placeholder="e.g., A+">

      <label>Location</label>
      <input type="text" name="location" value="<?=htmlspecialchars($location)?>" placeholder="City or area">

      <button type="submit">Search</button>
    </form>

    <h3>Results</h3>
    <table>
      <thead>
        <tr><th>Name</th><th>Age</th><th>Gender</th><th>Blood Group</th><th>Location</th><th>Contact</th><th>Email</th></tr>
      </thead>
      <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?=htmlspecialchars($row['name'])?></td>
          <td><?=htmlspecialchars($row['age'])?></td>
          <td><?=htmlspecialchars($row['gender'])?></td>
          <td><?=htmlspecialchars($row['blood_group'])?></td>
          <td><?=htmlspecialchars($row['location'])?></td>
          <td><?=htmlspecialchars($row['contact'])?></td>
          <td><?=htmlspecialchars($row['email'])?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <p><a href="index.php">Back to Home</a></p>
  </div>
</body>
</html>
<?php
$stmt->close();
?>
