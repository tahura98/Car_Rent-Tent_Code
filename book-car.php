<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;
$user_id = $_SESSION['user_id'];
$msg = "";

$car_sql = "SELECT * FROM cars WHERE id = $car_id";
$result = $conn->query($car_sql);
if ($result && $result->num_rows > 0) {
  $car = $result->fetch_assoc();
} else {
  die("Invalid car selected.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $pickup_location = $_POST['pickup_location'];
  $return_location = $_POST['return_location'];
  $pickup_date = $_POST['pickup_date'];
  $return_date = $_POST['return_date'];

  if ($pickup_location && $return_location && $pickup_date && $return_date) {
    $insert = "INSERT INTO bookings 
      (user_id, car_id, pickup_location, return_location, pickup_date, return_date, status, payment_status)
      VALUES 
      ($user_id, $car_id, '$pickup_location', '$return_location', '$pickup_date', '$return_date', 'pending','unpaid')";

    if ($conn->query($insert)) {
      header("Location: booking-success.php?id=" . $conn->insert_id);
      exit;
    } else {
      $msg = "❌ Booking failed: " . $conn->error;
    }
  } else {
    $msg = "❌ Please fill in all fields.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Book <?= $car['name'] ?> - Car Rental Port</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', sans-serif;
     background: url('image/my-bg.jpg') no-repeat center center / cover;

      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .booking-form {
      background: rgba(0,0,0,0.9);
      padding: 40px;
      border-radius: 12px;
      max-width: 600px;
      width: 100%;
      color: white;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    .booking-form h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 28px;
      color: #f1c40f;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
      font-size: 14px;
    }
    .form-group input {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-size: 15px;
    }
    .submit-btn {
      background: #f1c40f;
      color: black;
      border: none;
      padding: 15px;
      width: 100%;
      font-size: 16px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .submit-btn:hover {
      background: #e0b10e;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <form class="booking-form" method="POST">
    <h2>BOOK <?= strtoupper($car['name']) ?></h2>

    <?php if (!empty($msg)): ?>
      <div class="error"><?= $msg ?></div>
    <?php endif; ?>

    <div class="form-group">
      <label>Pickup Location</label>
      <input type="text" name="pickup_location" required />
    </div>

    <div class="form-group">
      <label>Return Location</label>
      <input type="text" name="return_location" required />
    </div>

    <div class="form-group">
      <label>Pickup Date & Time</label>
      <input type="datetime-local" name="pickup_date" required />
    </div>

    <div class="form-group">
      <label>Return Date & Time</label>
      <input type="datetime-local" name="return_date" required />
    </div>

    <button type="submit" class="submit-btn">BOOK NOW</button>
  </form>
</body>
</html>
