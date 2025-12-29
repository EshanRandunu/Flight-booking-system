<?php
session_start();
include_once 'config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];



 
    $stmt = $conn->prepare("UPDATE shanil SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $new_password, $username);
    if ($stmt->execute()) {
       
        $_SESSION['message'] = 'Password updated successfully!';
        header("Location: loginhtml.php");
        exit();
    } else {
 
        $_SESSION['error'] = 'Failed to update password. Please try again!';
        header("Location: reset_password.php?username=" . urlencode($username));
        exit();
    }
    $stmt->close();
}

$conn->close();
?>
