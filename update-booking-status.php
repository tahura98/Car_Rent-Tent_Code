<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';

$allowed = ['approved', 'cancelled'];
if ($id > 0 && in_array($status, $allowed)) {
  $sql = "UPDATE bookings SET status = '$status' WHERE id = $id";
  $conn->query($sql);
}

header("Location: manage-bookings.php");
exit;
?>
