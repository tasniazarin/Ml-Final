<?php
require 'db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if the token exists and is not yet verified
    $stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE verification_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($user['is_verified'] == 0) {

            
            $update = $conn->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
            $update->bind_param("i", $user['id']);
            if ($update->execute()) {
                echo "Your email has been successfully verified.";
            } else {
                echo "Verification failed. Please try again.";
            }
        } else {
            echo "Your email is already verified.";
        }
    } else {
        echo "Invalid or expired verification token.";
    }
} else {
    echo "No verification token provided.";
}
?>