<?php


require 'oshadhadb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $package = $conn->real_escape_string($_POST['package']);
    $fullName = $conn->real_escape_string($_POST['fullName']);
    $email = $conn->real_escape_string($_POST['email']);
    $cardNumber = $conn->real_escape_string($_POST['cardNumber']);
    $expiry = $conn->real_escape_string($_POST['expiry']);
    $cvv = $conn->real_escape_string($_POST['cvv']);

    

    
    $sql = "INSERT INTO payments (package, full_name, email, card_number, expiry_date, cvv)
            VALUES ('$package', '$fullName', '$email', '$cardNumber', '$expiry', '$cvv')";

    if ($conn->query($sql) === TRUE) {
        
        header("Location: Confirmation.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
