<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// Fetch cars
$sql = "SELECT * FROM cars ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Cars - Admin</title>
  <link rel="stylesheet" href="../style.css" />
  <style>
    body { font-family: sans-serif; background: #f4f7fa; }
    .admin-wrapper {
      max-width: 1000px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    h2 { margin-bottom: 20px; }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th { background: #eee; }
    .btn {
      padding: 6px 12px;
      background: #4e3ef5;
      color: white;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
    }
    .btn-danger {
      background: #e74c3c;
    }
    .btn-edit {
      background: #27ae60;
    }
    .btn:hover {
      opacity: 0.9;
    }
    .add-car-link {
      display: inline-block;
      margin-bottom: 15px;
      padding: 10px 20px;
      background: #4e3ef5;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="admin-wrapper">
    <h2>🚗 Manage Cars</h2>
    <a href="add-car.php" class="add-car-link">+ Add New Car</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Car Name</th>
          <th>Category</th>
          <th>Fuel</th>
          <th>Price/Day</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['name'] ?></td>
              <td><?= $row['category'] ?></td>
              <td><?= $row['fuel_type'] ?></td>
              <td>$<?= $row['price_per_day'] ?></td>
              <td><?= ucfirst($row['status']) ?></td>
              <td>
                <a href="edit-car.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                <a href="delete-car.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">No cars found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
