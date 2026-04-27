<?php
session_start();
require 'db_connect.php';

$pickup_location = $_GET['pickup_location'] ?? '';
$return_location = $_GET['return_location'] ?? '';
$pickup_date = $_GET['pickup_date'] ?? '';
$return_date = $_GET['return_date'] ?? '';
$type = $_GET['type'] ?? '';

$conditions = "1"; // always true
if (!empty($type)) {
  $conditions .= " AND category = '$type'";
}
if (!empty($pickup_location)) {
  $conditions .= " AND '$pickup_location' != ''";
}
if (!empty($return_location)) {
  $conditions .= " AND '$return_location' != ''";
}

$cars_sql = "SELECT * FROM cars WHERE $conditions";
$cars_result = $conn->query($cars_sql);

function isCarAvailable($conn, $car_id, $pickup_date, $return_date) {
  if (empty($pickup_date) || empty($return_date)) return true;

  $query = "SELECT id FROM bookings 
            WHERE car_id = $car_id 
            AND pickup_date < '$return_date' 
            AND return_date > '$pickup_date'";
  $result = $conn->query($query);
  return $result->num_rows === 0;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Search Cars - Car Rental Port</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: sans-serif;
      background: #f5f6fa;
      padding: 30px;
    }
    .search-box {
      background: white;
      padding: 20px;
      border-radius: 12px;
      max-width: 1000px;
      margin: 0 auto 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .search-box form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 15px;
    }
    input, select {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .car-grid {
      max-width: 1000px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }
    .car-card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .car-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 8px;
    }
    .car-card h3 {
      margin: 10px 0 5px;
      font-size: 18px;
    }
    .car-card p {
      font-size: 14px;
      color: #444;
      margin: 4px 0;
    }
    .price {
      font-size: 18px;
      font-weight: bold;
      margin-top: 8px;
    }
    .available {
      color: green;
      font-weight: bold;
    }
    .unavailable {
      color: red;
      font-weight: bold;
    }
    .rent-btn {
      display: block;
      background: #4e3ef5;
      color: white;
      text-align: center;
      padding: 10px;
      border-radius: 6px;
      margin-top: 10px;
      text-decoration: none;
      font-weight: bold;
    }
    .rent-btn.disabled {
      background: #ccc;
      pointer-events: none;
      cursor: not-allowed;
    }
  </style>
</head>
<body>

  <div class="search-box">
    <form method="GET">
      <input type="text" name="pickup_location" placeholder="Pickup Location" value="<?= htmlspecialchars($pickup_location) ?>" />
      <input type="text" name="return_location" placeholder="Return Location" value="<?= htmlspecialchars($return_location) ?>" />
      <input type="date" name="pickup_date" value="<?= $pickup_date ?>" />
      <input type="date" name="return_date" value="<?= $return_date ?>" />
      <select name="type">
        <option value="">All Types</option>
        <option value="Economy" <?= $type == 'Economy' ? 'selected' : '' ?>>Economy</option>
        <option value="SUV" <?= $type == 'SUV' ? 'selected' : '' ?>>SUV</option>
        <option value="Sedan" <?= $type == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
        <option value="Luxury" <?= $type == 'Luxury' ? 'selected' : '' ?>>Luxury</option>
      </select>
      <button type="submit">🔍 Search</button>
    </form>
  </div>

  <div class="car-grid">
    <?php if ($cars_result && $cars_result->num_rows > 0): ?>
      <?php while ($car = $cars_result->fetch_assoc()): 
        $available = isCarAvailable($conn, $car['id'], $pickup_date, $return_date);
      ?>
        <div class="car-card">
          <img src="image/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" />
          <h3><?= $car['name'] ?></h3>
          <p><strong>Type:</strong> <?= $car['category'] ?> | <strong>Fuel:</strong> <?= $car['fuel_type'] ?></p>
          <p><strong>Seats:</strong> <?= $car['seats'] ?> | <strong>Transmission:</strong> <?= $car['transmission'] ?></p>
          <p class="<?= $available ? 'available' : 'unavailable' ?>">
            <?= $available ? '✅ Available' : '❌ Not Available' ?>
          </p>
          <p class="price">$<?= $car['price_per_day'] ?>/day</p>
          <a href="<?= $available ? "book-car.php?car_id={$car['id']}" : '#' ?>" 
             class="rent-btn <?= $available ? '' : 'disabled' ?>">
             <?= $available ? 'Rent Now' : 'Unavailable' ?>
          </a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;">No cars found.</p>
    <?php endif; ?>
  </div>

</body>
</html>
