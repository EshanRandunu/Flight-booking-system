<?php


require 'oshadhadb.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

   
    $sql = "DELETE FROM payments WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: read_payment.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
