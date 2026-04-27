<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($car_id > 0) {
  $sql = "DELETE FROM cars WHERE id = $car_id";
  if ($conn->query($sql)) {
    // success
  } else {
    die("Error deleting car: " . $conn->error);
  }
}

header("Location: manage-cars.php");
exit;
?>
