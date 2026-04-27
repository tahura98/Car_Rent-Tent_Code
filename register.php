<?php
session_start();
require 'db_connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
  $phone = trim($_POST["phone"]);

  // Check if email already exists
  $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
  if ($check && $check->num_rows > 0) {
    $msg = "⚠️ Email already registered.";
  } else {
    $sql = "INSERT INTO users (name, email, password, phone, role) VALUES ('$name', '$email', '$password', '$phone', 'user')";
    if ($conn->query($sql)) {
      $_SESSION['user_id'] = $conn->insert_id;
      $_SESSION['user_name'] = $name;
      $_SESSION['user_email'] = $email;
      $_SESSION['user_role'] = 'user';
      header("Location: dashboard.php");
      exit;
    } else {
      $msg = "❌ Registration failed. Try again.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register - Car Rental Port</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background:url('image/3rd.jpg') no-repeat center center / cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      display: flex;
      width: 900px;
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .register-left {
      background:rgb(70, 69, 66);
      padding: 50px;
      flex: 1;
      position: relative;
      
    }
    .register-left h2 {
      color: #81c43b;
      font-size: 28px;
      margin-bottom: 25px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    label {
      font-size: 14px;
      display: block;
      margin-bottom: 5px;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    .register-btn {
      width: 100%;
      padding: 12px;
      background: #81c43b;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .register-btn:hover {
      background: #6bb72d;
    }
    .back-btn {
      width: 100%;
      margin-top: 12px;
      padding: 10px;
      background: transparent;
      border: 1px solid #aaa;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }
    .register-right {
      flex: 1;
      background: url('image/5th.jpg') no-repeat center center / cover;
    }
    .error {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="register-left">
      <h2>Create an Account</h2>

      <?php if (!empty($msg)): ?>
        <div class="error"><?= $msg ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" required />
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" />
        </div>
        <button type="submit" class="register-btn">Register</button>
      </form>
      <button class="back-btn" onclick="window.location.href='login.php'">Back to Login</button>
    </div>

    <div class="register-right"></div>
  </div>
</body>
</html>
