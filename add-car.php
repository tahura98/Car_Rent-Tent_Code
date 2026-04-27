<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name         = $_POST['name'];
  $category     = $_POST['category'];
  $price        = $_POST['price'];
  $fuel         = $_POST['fuel_type'];
  $seats        = $_POST['seats'];
  $transmission = $_POST['transmission'];
  $status       = $_POST['status'];
  $image        = $_POST['image']; // for now, use image URL or filename
  $description  = $_POST['description'];

  $sql = "INSERT INTO cars (name, category, price_per_day, fuel_type, seats, transmission, status, image, description)
          VALUES ('$name', '$category', '$price', '$fuel', '$seats', '$transmission', '$status', '$image', '$description')";

  if ($conn->query($sql)) {
    header("Location: manage-cars.php");
    exit;
  } else {
    $msg = "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add New Car - Admin</title>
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
      background: #4e3ef5;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #372edf;
    }
    .error {
      color: red;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <h2>➕ Add New Car</h2>

    <?php if (!empty($msg)): ?>
      <div class="error"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Car Name</label>
        <input type="text" name="name" required />
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category" required>
          <option value="Economy">Economy</option>
          <option value="SUV">SUV</option>
          <option value="Luxury">Luxury</option>
          <option value="Sedan">Sedan</option>
        </select>
      </div>
      <div class="form-group">
        <label>Price per Day ($)</label>
        <input type="number" step="0.01" name="price" required />
      </div>
      <div class="form-group">
        <label>Fuel Type</label>
        <select name="fuel_type" required>
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="Electric">Electric</option>
        </select>
      </div>
      <div class="form-group">
        <label>Seats</label>
        <input type="number" name="seats" required />
      </div>
      <div class="form-group">
        <label>Transmission</label>
        <select name="transmission" required>
          <option value="Automatic">Automatic</option>
          <option value="Manual">Manual</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="available">Available</option>
          <option value="unavailable">Unavailable</option>
        </select>
      </div>
      <div class="form-group">
        <label>Image Filename (e.g. car1.jpg)</label>
        <input type="file" name="image" />
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4"></textarea>
      </div>
      <button type="submit">Add Car</button>
    </form>
  </div>
</body>
</html>
