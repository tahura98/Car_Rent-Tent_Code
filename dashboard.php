<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// Fetch stats
$car_count = $conn->query("SELECT COUNT(*) as total FROM cars")->fetch_assoc()['total'];
$booking_count = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$user_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Car Rental Port</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 240px;
      background: #111c44;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar h4 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
      color: #f9a825;
    }
    .sidebar a {
      color: #ccc;
      padding: 12px 20px;
      display: block;
      text-decoration: none;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background: #1d2b53;
      color: #fff;
    }
    .main-content {
      margin-left: 240px;
      padding: 30px;
    }
    .top-bar {
      background: white;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .card:hover {
      transform: translateY(-2px);
      transition: 0.3s ease;
    }
    .table-hover tbody tr:hover {
  background-color: #f8f9fa;
  cursor: pointer;
}

  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>🚗 CarRental Admin</h4>
    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="manage-cars.php"><i class="bi bi-car-front-fill me-2"></i>Manage Cars</a>
    <a href="manage-bookings.php"><i class="bi bi-journal-bookmark me-2"></i>Manage Bookings</a>
    <a href="manage-users.php"><i class="bi bi-person-lines-fill me-2"></i>Manage Users</a>
    
    <a href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="top-bar">
      <h3>Welcome, Admin 👋</h3>
      <p class="text-muted">Overview of platform activity</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
      <!-- Total Cars -->
      <div class="col-md-3">
        <div class="card p-4 shadow-sm border-0">
          <div class="d-flex align-items-center">
            <div class="bg-primary-subtle text-primary p-3 rounded-circle me-3">
              <i class="bi bi-car-front-fill fs-4"></i>
            </div>
            <div>
              <h6 class="mb-1">Total Cars</h6>
              <h4><?= $car_count ?></h4>
            </div>
          </div>
        </div>
      </div>


      <!-- Total Bookings -->
      <div class="col-md-3">
        <div class="card p-4 shadow-sm border-0">
          <div class="d-flex align-items-center">
            <div class="bg-warning-subtle text-warning p-3 rounded-circle me-3">
              <i class="bi bi-calendar-check fs-4"></i>
            </div>
            <div>
              <h6 class="mb-1">Total Bookings</h6>
              <h4><?= $booking_count ?></h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Registered Users -->
      <div class="col-md-3">
        <div class="card p-4 shadow-sm border-0">
          <div class="d-flex align-items-center">
            <div class="bg-success-subtle text-success p-3 rounded-circle me-3">
              <i class="bi bi-people-fill fs-4"></i>
            </div>
            <div>
              <h6 class="mb-1">Registered Users</h6>
              <h4><?= $user_count ?></h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Static Revenue (Optional) -->
      <div class="col-md-3">
        <div class="card p-4 shadow-sm border-0">
          <div class="d-flex align-items-center">
            <div class="bg-danger-subtle text-danger p-3 rounded-circle me-3">
              <i class="bi bi-currency-dollar fs-4"></i>
            </div>
            <div>
              <h6 class="mb-1">Booked Revenue</h6>
              <h4>$1,320</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card p-4 shadow-sm border-0 mb-4">
  <h5 class="mb-4">Performance</h5>
  <canvas id="performanceChart" height="100"></canvas>
</div>
<div class="card p-4 shadow-sm border-0 mb-5">
  <h5 class="mb-4">Recent Orders</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Customer</th>
          <th>Car</th>
          <th>Pickup Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $recent = $conn->query("
          SELECT b.id, u.name AS customer, c.name AS car, b.pickup_date, b.status
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN cars c ON b.car_id = c.id
          ORDER BY b.id DESC
          LIMIT 5
        ");
        while ($row = $recent->fetch_assoc()):
        ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['customer'] ?></td>
            <td><?= $row['car'] ?></td>
            <td><?= date('d M Y', strtotime($row['pickup_date'])) ?></td>
            <td>
              <?php
              $status = $row['status'];
              $statusColor = '';

              if ($status === 'approved') {
              $statusColor = 'background-color:#28a745; color: #fff;'; // Green
              } elseif ($status === 'pending') {
              $statusColor = 'background-color:#fd7e14; color: #fff;'; // Orange
              } elseif ($status === 'cancelled') {
              $statusColor = 'background-color:#dc3545; color: #fff;'; // Red
              }

    echo "<span style='padding: 5px 10px; border-radius: 20px; font-size: 13px;". $statusColor."'>".$status."</span>";
    ?>
</td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>


  </div>
  <script>
  const ctx = document.getElementById('performanceChart').getContext('2d');
  const performanceChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
      datasets: [
        {
          label: 'Bookings',
          data: [12, 19, 10, 5, 8, 15, 13, 9, 6, 10],
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
          borderRadius: 4,
        },
        {
          label: 'Page Views',
          type: 'line',
          data: [20, 25, 18, 12, 22, 28, 30, 27, 20, 26],
          borderColor: 'rgba(255, 99, 132, 1)',
          backgroundColor: 'rgba(255, 99, 132, 0.1)',
          tension: 0.4,
          fill: true,
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' }
      }
    }
  });
</script>

</body>
</html>