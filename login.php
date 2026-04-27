<?php
session_start();
require 'db_connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"]);
  $password = $_POST["password"];

  $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
  $result = $conn->query($sql);

  if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user["password"])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      $_SESSION['user_email'] = $user['email'];
      $_SESSION['user_role'] = $user['role'];

      header("Location: " . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php'));
      exit;
    } else {
      $msg = "Invalid credentials.";
    }
  } else {
    $msg = "No account found.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Car Rental Port</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background:url('image/2nd.png') no-repeat center center / cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      display: flex;
      width: 900px;
      background: rgba(255, 255, 255, 0.15);
      
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .login-left {
      background: rgba(100, 96, 83, 0.6);
      padding: 50px;
      flex: 1;
      position: relative;
      
    }
    .login-left h2 {
      color:rgb(40, 63, 16);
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
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    .remember {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    .remember input {
      margin-right: 8px;
    }
    .login-btn {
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
    .login-btn:hover {
      background: #6bb72d;
    }
    .guest-btn {
      width: 100%;
      margin-top: 12px;
      padding: 10px;
      background: transparent;
      border: 1px solid #aaa;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      color:white;
    }
    .login-right {
      flex: 1;
      background: url('image/login.jpg') no-repeat center center / cover;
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
    <div class="login-left">
      <h2>Login</h2>

      <?php if (!empty($msg)): ?>
        <div class="error"><?= $msg ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required />
        </div>
        <div class="remember">
          <input type="checkbox" id="remember" />
          <label for="remember">Remember me</label>
        </div>
        <button type="submit" class="login-btn">Login</button>
      </form>
      <button class="guest-btn" onclick="window.location.href='index.html'">Continue as Guest</button>
      <button class="login-btn" style="margin-top:10px" onclick="window.location.href='register.php'">Don't Have Any Acount? Register Here</button>
    </div>

    <div class="login-right"></div>
  </div>
</body>
</html>
