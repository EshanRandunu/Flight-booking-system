<?php
include 'connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $age = intval($_POST['age']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $vtype = mysqli_real_escape_string($conn, $_POST['vtype']);
    $uname = mysqli_real_escape_string($conn, $_POST['uname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    if (isset($_POST['update'])) {
        $sql = "UPDATE users SET 
                    fname = '$fname', 
                    lname = '$lname', 
                    age = '$age', 
                    mobile = '$mobile', 
                    email = '$email', 
                    address = '$address', 
                    country = '$country', 
                    vtype = '$vtype', 
                    uname = '$uname', 
                    password = '$password', 
                    gender = '$gender' 
                WHERE id = '$id'";
    } else {
        $sql = "INSERT INTO users (id, fname, lname, age, mobile, email, address, country, vtype, uname, password, gender)
                VALUES ('$id', '$fname', '$lname', '$age', '$mobile', '$email', '$address', '$country', '$vtype', '$uname', '$password', '$gender')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Record updated/created successfully!";
        echo"<br><br><a href='read.php' style='text-decoration: none; color: #007bff;'>Click here to view submissions.</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

