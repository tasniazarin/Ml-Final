<?php
$host = "localhost";
$user = "root";
$pass = ""; // your DB password
$db = "user_info"; // replace with your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>