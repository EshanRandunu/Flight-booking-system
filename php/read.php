<?php
include 'connect.php'; 

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <h1>All Registered Users</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Address</th>
            <th>Country</th>
            <th>Visa Type</th>
            <th>Username</th>
            <th>Gender</th>
            <th>Actions</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['fname']}</td>
                        <td>{$row['lname']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['mobile']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['address']}</td>
                        <td>{$row['country']}</td>
                        <td>{$row['vtype']}</td>
                        <td>{$row['uname']}</td>
                        <td>{$row['gender']}</td>
                        <td>
                            <a href='update.php?id={$row['id']}'>Edit</a> | 
                            <a href='delete.php?id={$row['id']}'>Delete</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='13'>No users found</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
echo"<br><br><a href='http://localhost/neshan/src/uregister_page.php' style='text-decoration: none; color: #007bff;'>Click here to go back to regisreation form</a>";

mysqli_close($conn); 
?>
