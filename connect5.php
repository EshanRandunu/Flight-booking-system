<?php
$con=new mysqli('localhost','root','','airvoyager');
if($con){
echo"";

}else{
    die(mysqli_error($con));
}


?>