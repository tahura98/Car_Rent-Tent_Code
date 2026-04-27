<?php
session_start();
require 'db_connect.php';

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($car_id <= 0) { die("Car not found."); }

// Fetch car
$car = $conn->query("SELECT * FROM cars WHERE id = $car_id")->fetch_assoc();
if (!$car) { die("Car not found."); }

// Handle new review
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
  $rating = intval($_POST['rating']);
  $comment = trim($_POST['comment']);
  $user_id = $_SESSION['user_id'];

  if ($rating >= 1 && $rating <= 5) {
    $conn->query("INSERT INTO reviews (user_id, car_id, rating, comment) VALUES ($user_id, $car_id, $rating, '$comment')");
    header("Location: car-details.php?id=$car_id"); // refresh
    exit;
  } else {
    $msg = "Invalid rating.";
  }
}

// Get reviews
$reviews = $conn->query("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE car_id = $car_id ORDER BY created_at DESC");
$avg_result = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE car_id = $car_id")->fetch_assoc();
$avg_rating = round($avg_result['avg_rating'], 1);
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= $car['name'] ?> - Car Details</title>
  <style>
    body {
      font-family: sans-serif;
      background: #f4f6fa;
      padding: 40px;
    }
    .car-box {
      background: white;
      max-width: 800px;
      margin: auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    h2 { margin-bottom: 10px; }
    img {
      width: 100%;
      max-height: 300px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .rating {
      font-size: 20px;
      color: #f1c40f;
    }
    .review-form {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid #ddd;
    }
    textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      margin-bottom: 15px;
      border-radius: 6px;
    }
    button {
      background: #4e3ef5;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }
    .review {
      background: #fafafa;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
    }
    .review strong {
      display: block;
      font-size: 15px;
    }
  </style>
</head>
<body>

  <div class="car-box">
    <h2><?= $car['name'] ?> (<?= $car['category'] ?>)</h2>
    <p><strong>Price:</strong> $<?= $car['price_per_day'] ?>/day</p>
    <img src="image/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" />

    <p class="rating">⭐ <?= $avg_rating ?>/5 average from <?= $reviews->num_rows ?> reviews</p>

    <h3>User Reviews:</h3>
    <?php if ($reviews->num_rows > 0): ?>
      <?php while ($r = $reviews->fetch_assoc()): ?>
        <div class="review">
          <strong><?= $r['name'] ?> - ⭐ <?= $r['rating'] ?>/5</strong>
          <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No reviews yet.</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
      <div class="review-form">
        <h3>Leave a Review</h3>
        <?php if (!empty($msg)): ?><p style="color:red"><?= $msg ?></p><?php endif; ?>
        <form method="POST">
          <label>Rating (1–5)</label>
          <select name="rating" required>
            <option value="">Choose</option>
            <?php for ($i=1; $i<=5; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
          </select>
          <label>Comment</label>
          <textarea name="comment" rows="4" required></textarea>
          <button type="submit">Submit Review</button>
        </form>
      </div>
    <?php else: ?>
      <p><a href="login.php">Login</a> to leave a review.</p>
    <?php endif; ?>
  </div>

</body>
</html>
