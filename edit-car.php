<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch car data
$sql = "SELECT * FROM cars WHERE id = $car_id";
$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) {
  die("Car not found.");
}
$car = $result->fetch_assoc();

$msg = "";

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name         = $_POST['name'];
  $category     = $_POST['category'];
  $price        = $_POST['price'];
  $fuel         = $_POST['fuel_type'];
  $seats        = $_POST['seats'];
  $transmission = $_POST['transmission'];
  $status       = $_POST['status'];
  $image        = $_POST['image'];
  $description  = $_POST['description'];

  $update_sql = "UPDATE cars SET
    name='$name',
    category='$category',
    price_per_day='$price',
    fuel_type='$fuel',
    seats='$seats',
    transmission='$transmission',
    status='$status',
    image='$image',
    description='$description'
    WHERE id = $car_id";

  if ($conn->query($update_sql)) {
    header("Location: manage-cars.php");
    exit;
  } else {
    $msg = "Error updating car: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Car - Admin</title>
  <link rel="stylesheet" href="../style.css" />
  <style>
    .form-wrapper {
      max-width: 700px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      font-family: sans-serif;
    }
    h2 { margin-bottom: 20px; }
    .form-group {
      margin-bottom: 15px;
    }
    label { display: block; font-weight: bold; margin-bottom: 5px; }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      background: #27ae60;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #219150;
    }
    .error {
      color: red;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <h2>✏️ Edit Car - <?= $car['name'] ?></h2>

    <?php if (!empty($msg)): ?>
      <div class="error"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Car Name</label>
        <input type="text" name="name" value="<?= $car['name'] ?>" required />
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category" required>
          <?php
          $categories = ['Economy', 'SUV', 'Luxury', 'Sedan'];
          foreach ($categories as $cat) {
            echo "<option value='$cat'" . ($car['category'] === $cat ? ' selected' : '') . ">$cat</option>";
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label>Price per Day ($)</label>
        <input type="number" step="0.01" name="price" value="<?= $car['price_per_day'] ?>" required />
      </div>
      <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuel_type" required>
          <?php
          $fuels = ['Petrol', 'Diesel', 'Electric'];
          foreach ($fuels as $f) {
            echo "<option value='$f'" . ($car['fuel_type'] === $f ? ' selected' : '') . ">$f</option>";
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label>Seats</label>
        <input type="number" name="seats" value="<?= $car['seats'] ?>" required />
      </div>
      <div class="form-group">
        <label>Transmission</label>
        <select name="transmission" required>
          <?php
          $trans = ['Automatic', 'Manual'];
          foreach ($trans as $t) {
            echo "<option value='$t'" . ($car['transmission'] === $t ? ' selected' : '') . ">$t</option>";
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="available" <?= $car['status'] === 'available' ? 'selected' : '' ?>>Available</option>
          <option value="unavailable" <?= $car['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
        </select>
      </div>
      <div class="form-group">
        <label>Image Filename</label>
        <input type="text" name="image" value="<?= $car['image'] ?>" />
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"><?= $car['description'] ?></textarea>
      </div>
      <button type="submit">Update Car</button>
    </form>
  </div>
</body>
</html>
