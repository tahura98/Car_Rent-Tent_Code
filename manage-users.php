<?php
session_start();
require '../db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// Delete user if action=delete&id=
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
  $id = intval($_GET['id']);
  if ($id !== $_SESSION['user_id']) { // prevent self-delete
    $conn->query("DELETE FROM users WHERE id = $id AND role = 'user'");
    header("Location: manage-users.php");
    exit;
  }
}

// Fetch users (excluding admins)
$users = $conn->query("SELECT * FROM users WHERE role = 'user' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Users - Admin</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6fa;
      padding: 40px;
    }
    h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      border-radius: 8px;
      overflow: hidden;
    }
    th, td {
      padding: 14px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }
    th {
      background: #2c3e50;
      color: white;
    }
    tr:hover {
      background: #f9f9f9;
    }
    .delete-btn {
      background: #e74c3c;
      color: white;
      padding: 6px 10px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    .delete-btn:hover {
      background: #c0392b;
    }
  </style>
</head>
<body>

  <h2>👥 Manage Registered Users</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Role</th>
      <th>Action</th>
    </tr>
    <?php if ($users && $users->num_rows > 0): ?>
      <?php while ($user = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $user['id'] ?></td>
          <td><?= htmlspecialchars($user['name']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['phone']) ?></td>
          <td><?= $user['role'] ?></td>
          <td>
            <a href="manage-users.php?action=delete&id=<?= $user['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">
              Delete
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No users found.</td></tr>
    <?php endif; ?>
  </table>

</body>
</html>
