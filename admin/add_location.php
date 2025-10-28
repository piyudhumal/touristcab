<?php include 'db.php'; ?>
<form method="post">
  <input type="text" name="from_location" placeholder="From Location" required>
  <input type="text" name="to_location" placeholder="To Location" required>
  <button type="submit">Add Location</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from = $_POST['from_location'];
    $to = $_POST['to_location'];
    $conn->query("INSERT INTO locations (from_location, to_location) VALUES ('$from', '$to')");
    echo "Location added!";
}
?>
