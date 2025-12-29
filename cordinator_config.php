<?php
$conn=new mysqli("localhost","root","","airvoyager");

if($conn->connect_error){
    die("connection fail".$conn->connect_error);
}

?>