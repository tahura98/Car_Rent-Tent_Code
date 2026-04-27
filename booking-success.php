<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT b.*, c.name AS car_name 
        FROM bookings b 
        JOIN cars c ON b.car_id = c.id 
        WHERE b.id = $booking_id AND b.user_id = " . $_SESSION['user_id'] . " LIMIT 1";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
  die("Booking not found.");
}

$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Booking Confirmed - Car Rental Port</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .confirm-wrapper {
      max-width: 700px;
      margin: 60px auto;
      padding: 30px;
      background: #e8f9e9;
      border-radius: 15px;
      text-align: center;
      font-family: sans-serif;
    }
    .confirm-wrapper h2 {
      color: #27ae60;
    }
    .confirm-details {
      text-align: left;
      margin-top: 25px;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .confirm-details p {
      margin: 8px 0;
    }
    .go-home {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #4e3ef5;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="confirm-wrapper">
    <h2>✅ Booking Confirmed!</h2>
    <p>Thank you, <?= $_SESSION['user_name'] ?>. Your booking has been placed.</p>

    <div class="confirm-details">
      <p><strong>Car:</strong> <?= $booking['car_name'] ?></p>
      <p><strong>Pickup:</strong> <?= $booking['pickup_location'] ?> at <?= $booking['pickup_date'] ?></p>
      <p><strong>Return:</strong> <?= $booking['return_location'] ?> at <?= $booking['return_date'] ?></p>
      <p><strong>Status:</strong> <?= ucfirst($booking['status']) ?></p>
    </div>

    <a href="dashboard.php" class="go-home">← Back to Dashboard</a>
  </div>
</body>
</html>
