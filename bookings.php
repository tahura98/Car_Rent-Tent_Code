<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT b.*, c.name AS car_name FROM bookings b JOIN cars c ON b.car_id = c.id WHERE b.user_id = $user_id ORDER BY b.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #102e86ff;
        }
        .booking-table {
            margin-top: 40px;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .status-pending {
            background-color: #f9ae3b;
            color: white;
        }
        .status-approved {
            background-color: #28c76f;
            color: white;
        }
        .icon-text {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }
        .table thead {
            background-color: #edf0f5;
        }
        h2 i {
            margin-right: 10px;
        }
        h2{color:white};

        .back-btn{border-radius:100%};
    </style>
</head>
<body>

<div class="container booking-table">
    <h2 class="text-center"><i class="fas fa-file-alt"></i>My Bookings</h2>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    <table class="table table-bordered align-middle text-center shadow-sm mt-4">
        <thead>
            <tr>
                <th>#</th>
                <th>Car</th>
                <th>Pickup</th>
                <th>Return</th>
                <th>Pickup Location</th>
                <th>Return Location</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $serial = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $pickup_datetime = $row['pickup_date'];
                $return_datetime = $row['return_date'];

                $pickup_location = $row['pickup_location'];
                $return_location = $row['return_location'];

                $status = ucfirst($row['status']);
                $status_class = $status == 'Approved' ? 'status-approved' : 'status-pending';
                ?>
                <tr>
                    <td><?= $serial++; ?></td>
                    <td><?= htmlspecialchars($row['car_name']) ?></td>
                    <td>
                        <div class="icon-text">
                            <i class="fas fa-calendar"></i> <?= date("Y-m-d", strtotime($pickup_datetime)) ?>
                        </div>
                        <div class="icon-text">
                            <i class="fas fa-clock"></i> <?= date("H:i:s", strtotime($pickup_datetime)) ?>
                        </div>
                    </td>
                    <td>
                        <div class="icon-text">
                            <i class="fas fa-calendar-check"></i> <?= date("Y-m-d", strtotime($return_datetime)) ?>
                        </div>
                        <div class="icon-text">
                            <i class="fas fa-clock"></i> <?= date("H:i:s", strtotime($return_datetime)) ?>
                        </div>
                    </td>
                    <td><i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($pickup_location) ?></td>
                    <td><i class="fas fa-map-pin me-1"></i> <?= htmlspecialchars($return_location) ?></td>
                    <td>
                        <span class="status-badge <?= $status_class ?>"><?= $status ?></span>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
