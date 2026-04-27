<?php
session_start();
require 'db_connect.php';

$sql = "SELECT * FROM cars ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Browse Cars - Car Rental Port</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* Container and Grid */
    body {
      background:rgb(110, 144, 212);
      font-family: 'Segoe UI', sans-serif;
      padding: 40px 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 40px;
      font-size: 2.5rem;
      color: #2c3e50;
    }
    .car-grid {
      display: grid;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    }

    /* Card */
    .car-card {
      background: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
      display: flex;
      flex-direction: column;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .car-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    /* Image */
    .car-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    /* Details */
    .car-info {
      flex: 1;
      padding: 20px;
    }
    .car-info h2 {
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: #2c3e50;
    }
    .car-info p {
      font-size: 0.95rem;
      color: #555555;
      margin: 6px 0;
    }
    .price {
      margin-top: 12px;
      font-size: 1.2rem;
      font-weight: 700;
      color: #e67e22;
    }

    /* Status Badge */
    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 0.8rem;
      color: #ffffff;
      margin-top: 10px;
    }
    .badge.available { background: #27ae60; }
    .badge.unavailable { background: #c0392b; }

    /* Unique Button */
    .btn-unique {
      display: block;
      text-align: center;
      margin: 20px;
      padding: 12px 0;
      background: linear-gradient(135deg, #ff9a00 0%, #d4145a 100%);
      color: #ffffff;
      text-transform: uppercase;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .btn-unique::before {
      content: '';
      position: absolute;
      top: 0; left: -100%;
      width: 100%; height: 100%;
      background: rgba(255,255,255,0.2);
      transition: left 0.5s;
    }
    .btn-unique:hover::before {
      left: 100%;
    }
    .btn-unique:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .back-btn {
  display: inline-block;
  margin-bottom: 25px;
  padding: 10px 18px;
  background: #2c3e50;
  color: #fff;
  text-decoration: none;
  font-weight: bold;
  border-radius: 6px;
  transition: background 0.3s;
}
.back-btn:hover {
  background: #1a252f;
}

  </style>
</head>
<body>

  <h1>🚘 Explore Our Fleet</h1>


  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>



  <div class="car-grid">
    <?php while ($car = $result->fetch_assoc()): 
      $statusClass = $car['status'] === 'available' ? 'available' : 'unavailable';
    ?>
      <div class="car-card">
        <img src="image/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" />
        <div class="car-info">
          <h2><?= htmlspecialchars($car['name']) ?></h2>
          <p><strong>Category:</strong> <?= htmlspecialchars($car['category']) ?></p>
          <p><strong>Fuel:</strong> <?= htmlspecialchars($car['fuel_type']) ?> | <strong>Seats:</strong> <?= (int)$car['seats'] ?></p>
          <p><strong>Transmission:</strong> <?= htmlspecialchars($car['transmission']) ?></p>
          <p class="price"><b>৳</b><?= number_format($car['price_per_day'], 2) ?>/day</p>
          <span class="badge <?= $statusClass ?>"><?= ucfirst($statusClass) ?></span>
        </div>
        <button 
          class="btn-unique" 
          onclick="location.href='search-cars.php?type=<?= urlencode($car['category']) ?>'">
          Check Availability
        </button>
        <a href="car-details.php?id=<?= $car['id'] ?>" class="btn-unique">📝 View Details & Reviews</a>

      </div>
    <?php endwhile; ?>
  </div>
  

</body>
</html>
