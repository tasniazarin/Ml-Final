<?php
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 



ini_set('display_errors', 1);
error_reporting(E_ALL);

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$verification_token = bin2hex(random_bytes(16));
$is_verified = 0;


$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "Email already registered.";
    exit();
}


$stmt = $conn->prepare("INSERT INTO users (name, email, password, is_verified, verification_token, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssis", $name, $email, $hashed_password, $is_verified, $verification_token);

if ($stmt->execute()) {


//email verification
    $mail = new PHPMailer(true);
    try {
        
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';  
        $mail->SMTPAuth   = true;
        $mail->Username   = 'cse_182210012101180@lus.ac.bd'; 
        $mail->Password   = 'codc zprx mhia czqt';   
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

      
        $mail->setFrom('cse_182210012101180@lus.ac.bd', 'Your Website');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email Address';
        $verification_link = "http://localhost/WEB-2/verify.php?token=" . $verification_token;
        $mail->Body    = "Hi $name,<br><br>Please click the link below to verify your email address:<br><a href='$verification_link'>$verification_link</a><br><br>Thank you!";

        $mail->send();
        echo "success";
    } catch (Exception $e) {
        echo "Registration succeeded, but failed to send verification email. Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Registration failed: " . $stmt->error;
}
?>