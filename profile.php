<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";

// Fetch user info
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $phone = trim($_POST['phone']);
  $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

  if ($password) {
    $sql = "UPDATE users SET name='$name', phone='$phone', password='$password' WHERE id=$user_id";
  } else {
    $sql = "UPDATE users SET name='$name', phone='$phone' WHERE id=$user_id";
  }

  if ($conn->query($sql)) {
    $msg = "✅ Profile updated successfully.";
    $_SESSION['user_name'] = $name;
  } else {
    $msg = "❌ Update failed.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Profile</title>
  <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
  <style>
    body {
      background:rgb(120, 161, 244);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 50px 20px;
    }
    .profile-box {
      background: white;
      max-width: 500px;
      width: 100%;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }
    .form-group {
      margin-bottom: 18px;
    }
    label {
      font-weight: bold;
      margin-bottom: 6px;
      display: block;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      background: #4e3ef5;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      margin-top: 15px;
      cursor: pointer;
    }
    .btn:hover {
      background: #3a2ed0;
    }
    .message {
      margin-bottom: 15px;
      text-align: center;
      font-weight: bold;
      color: green;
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
  background:rgb(39, 56, 71);
}
  </style>
</head>
<body>
  <div class="profile-box">
    <h2>👤 My Profile</h2>

    <?php if (!empty($msg)): ?>
      <div class="message"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
      </div>

      <div class="form-group">
        <label>Email (cannot change)</label>
        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
      </div>

      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
      </div>

      <div class="form-group">
        <label>New Password (optional)</label>
        <input type="password" name="password" placeholder="Leave blank to keep current password">
      </div>

      <button type="submit" class="btn">Update Profile</button>
    </form>
  </div>
</body>
</html>
