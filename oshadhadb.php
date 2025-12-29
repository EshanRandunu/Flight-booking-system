<?php



 $conn = new mysqli("localhost", "root", "", "airvoyager");

 if ($conn -> connect_error)
 {
   die("connection faild" . $conn->connect_error);

 } 


?>