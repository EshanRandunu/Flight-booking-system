<?php


require 'oshadhadb.php';

$sql = "SELECT id,package,full_name,email,card_number,expiry_date,cvv FROM payments ";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Records</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>All Payment Records</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Package</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Card Number</th>
            <th>Expiry Date</th>
            <th>CVV</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>". $row["id"]. "</td>
                        <td>". ucfirst($row["package"]). "</td>
                        <td>". htmlspecialchars($row["full_name"]). "</td>
                        <td>". htmlspecialchars($row["email"]). "</td>
                        <td>". htmlspecialchars($row["card_number"]). "</td>
                        <td>". htmlspecialchars($row["expiry_date"]). "</td>
                        <td>". htmlspecialchars($row["cvv"]). "</td>
                        <td>
                            <a href='update_payment.php?id=". $row["id"] ."'>Edit</a> | 
                            <a href='delete_payment.php?id=". $row["id"] ."' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No records found.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
