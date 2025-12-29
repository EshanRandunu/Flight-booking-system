<?php
include 'connect.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "User not found";
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <h1>Update User</h1>

    <form action="user.php" method="POST" id="myform">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>"> 

        <label for="fname">First Name:</label>
        <input type="text" name="fname" id="fname" value="<?php echo $row['fname']; ?>" required><br>

        <label for="lname">Last Name:</label>
        <input type="text" name="lname" id="lname" value="<?php echo $row['lname']; ?>" required><br>

        <label for="age">Age:</label>
        <input type="number" name="age" id="age" value="<?php echo $row['age']; ?>" required><br>

        <label for="mobile">Mobile:</label>
        <input type="text" name="mobile" id="mobile" value="<?php echo $row['mobile']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo $row['email']; ?>" required><br>

        <label for="address">Address:</label>
        <input type="text" name="address" id="address" value="<?php echo $row['address']; ?>" required><br>

        <label for="country">Country:</label>
        <input type="text" name="country" id="country" value="<?php echo $row['country']; ?>" required><br>

        <label for="vtype">Visa Type:</label>
        <input type="text" name="vtype" id="vtype" value="<?php echo $row['vtype']; ?>" required><br>

        <label for="uname">Username:</label>
        <input type="text" name="uname" id="uname" value="<?php echo $row['uname']; ?>" required><br>

        <label for="password">Password:</label>
        <input type="text" name="password" id="password" value="<?php echo $row['password']; ?>"required><br>

        <label for="gender">Gender:</label>
        <input type="text" name="gender" id="gender" value="<?php echo $row['gender']; ?>" required><br>

        <input type="submit" name="update" value="Update User">
    </form>

    <a href="read.php">Back to Users List</a>
</body>
</html>
