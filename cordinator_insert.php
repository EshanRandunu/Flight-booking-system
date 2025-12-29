<?php
require'cordinator_config.php';

$id=$_POST["id_no"];
$name=$_POST["name"];
$phoneNo=$_POST["phone"];
$email=$_POST["email"];
$message=$_POST["message"];

$sql="INSERT INTO customer VALUES('$id','$name','$phoneNo','$email','$message')";

if($conn->query($sql)){
    echo "<div style='padding: 10px; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;'>";
    echo "<strong>Success!</strong> Your information has been submitted successfully.<br>";
    echo "<br><a href='cordinator_read.php' style='text-decoration: none; color: #007bff;'>Click here to view your submission.</a>";
    echo "<br><br><a href='cordinator.php' style='text-decoration: none; color: #007bff;'>click here make a another message.</a>";
    echo "</div>";

}else{
    echo "<div style='padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px;'>";
    echo "<strong>Error!</strong> " . $conn->error;
    echo "</div>";
}

$conn->close();

?>
