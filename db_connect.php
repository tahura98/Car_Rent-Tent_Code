<?php
$host = "localhost";
$dbname = "car_rental_port";
$username = "root"; // or your DB user
$password = "";     // or your DB password

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
