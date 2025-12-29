<?php
session_start();
include_once 'config.php'; 


$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';


if (!empty($user) && !empty($pass)) {
    
    $stmt = $conn->prepare("SELECT * FROM shanil WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass); 
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        
        header("Location: flightdetails.html");
        exit();
    } else {
       
        $_SESSION['error'] = 'Incorrect username or password!';
        header("Location: loginhtml.php");
        exit();
    }
    $stmt->close();
} else {
   
    $_SESSION['error'] = 'Please fill all fields!';
    header("Location: loginhtml.php");
    exit();
}

$conn->close();
?>
