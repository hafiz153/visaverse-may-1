<?php
$servername = "localhost";
$username = "root";
$password = env('DB_PASSWORD_Live','');

try {
  $conn = new PDO("mysql:host=$servername;dbname=robi", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>
