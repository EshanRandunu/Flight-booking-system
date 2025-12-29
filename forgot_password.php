<?php
session_start();
include_once 'config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];

    $stmt = $conn->prepare("SELECT * FROM shanil WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      
        header("Location: reset_password.php?username=" . urlencode($username));
        exit();
    } else {
       
        $_SESSION['error'] = 'Username does not exist!';
        header("Location: forgot_passwordhtml.php");
        exit();
    }
}

$conn->close();
?>
