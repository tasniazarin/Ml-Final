<?php
require 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password, is_verified FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    //Add this check
    if ($user['is_verified'] == 0) {
        echo "Please verify your email before logging in.";
        exit();
    }

    if (password_verify($password, $user['password'])) {
        echo "success";
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No account found with this email.";
}
?>