<?php
include 'connect.php'; 

$id = $_GET['id']; 

$sql = "DELETE FROM users WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo "User deleted successfully!";
    echo"<br><br><a href='read.php' style='text-decoration: none; color: #007bff;'>Click here to view submissions.</a>";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

mysqli_close($conn); 
?>
