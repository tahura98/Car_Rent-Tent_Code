<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// Handle filters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$sql = "SELECT b.*, u.name AS user_name, u.email, c.name AS car_name
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN cars c ON b.car_id = c.id
        WHERE 1";

if (!empty($search)) {
  $search = $conn->real_escape_string($search);
  $sql .= " AND (u.name LIKE '%$search%' OR u.email LIKE '%$search%')";
}

if (!empty($status_filter)) {
  $status_filter = $conn->real_escape_string($status_filter);
  $sql .= " AND b.status = '$status_filter'";
}

$sql .= " ORDER BY b.pickup_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings - Admin</title>
  <link rel="stylesheet" href="../style.css" />
  <style>
    body { font-family: sans-serif; background: #f4f7fa; }
    .admin-container {
      max-width: 1100px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      font-size: 14px;
      text-align: left;
    }
    th { background: #eee; }
    .action-btn {
      padding: 6px 12px;
      background: #27ae60;
      color: white;
      border-radius: 6px;
      font-size: 13px;
      text-decoration: none;
      margin-right: 5px;
    }
    .cancel-btn {
      background: #e74c3c;
    }
    form {
      margin-bottom: 20px;
    }
    input, select, button {
      padding: 8px 10px;
      margin-right: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <div class="admin-container">
    <h2>📋 Manage Bookings</h2>

    <!-- Search and Filter Form -->
    <form method="GET">
      <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>" />
      <select name="status">
        <option value="">All Status</option>
        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $status_filter === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
      </select>
      <button type="submit">🔍 Filter</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Car</th>
          <th>Pickup</th>
          <th>Return</th>
          <th>Status</th>
          
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($b = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $b['id'] ?></td>
              <td><?= $b['user_name'] ?> <br><small><?= $b['email'] ?></small></td>
              <td><?= $b['car_name'] ?></td>
              <td><?= $b['pickup_location'] ?><br><?= $b['pickup_date'] ?></td>
              <td><?= $b['return_location'] ?><br><?= $b['return_date'] ?></td>
              <td><strong><?= ucfirst($b['status']) ?></strong></td>
              
              <td>
                <a href="update-booking-status.php?id=<?= $b['id'] ?>&status=approved" class="action-btn">Approve</a>
                <a href="update-booking-status.php?id=<?= $b['id'] ?>&status=cancelled" class="action-btn cancel-btn">Cancel</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8">No bookings found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
