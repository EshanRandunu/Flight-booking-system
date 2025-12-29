<?php
require 'cordinator_config.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM customer WHERE id = ?");
    $stmt->bind_param("s", $id); 

    if ($stmt->execute()) {
        echo "<div style='padding: 10px; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;'>";
        echo "<strong>Success!</strong> Customer has been deleted successfully.";
        echo "<br><a href='cordinator_read.php' style='text-decoration: none; color: #007bff;'>Click here to go back to customer list.</a>";
        echo "</div>";
    } else {
        echo "<div style='padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px;'>";
        echo "<strong>Error!</strong> " . $stmt->error;
        echo "</div>";
    }

    $stmt->close();
} else {
    echo "<div style='padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px;'>";
    echo "<strong>Error!</strong> No ID specified for deletion.";
    echo "</div>";
}

$conn->close();
?>
