<?php
include 'connect5.php';

if (isset($_GET['read5id'])) {
    $id = intval($_GET['read5id']);

    $sql = "SELECT * FROM `neshan` WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);  
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $email = $row['email'];
        $address = $row['address'];
        $number = $row['number'];
        $subject = $row['subject'];
        $message = $row['message'];
    } else {
        echo "No record found with ID: " . $id;
        exit;
    }
} else {
    echo "ID not provided";
    exit;
}

$stmt->close();
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read User</title>
    <style>
        .container {
            width: 50%;
            margin: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Details</h2>
        <table>
            <tr>
                <th>ID</th>
                <td><?php echo $id; ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?php echo $name; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $email; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $address; ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?php echo $number; ?></td>
            </tr>
            <tr>
                <th>Subject</th>
                <td><?php echo $subject; ?></td>
            </tr>
            <tr>
                <th>Message</th>
                <td><?php echo $message; ?></td>
            </tr>
        </table>
    </div>
</body>
</html>



