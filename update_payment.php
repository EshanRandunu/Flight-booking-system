<?php


require 'oshadhadb.php';


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM payments WHERE id = $id");

    if ($result->num_rows == 1) {
        $payment = $result->fetch_assoc();
    } else {
        echo "Record not found.";
        exit();
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $package = $_POST['package'];
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $cardNumber = $_POST['cardNumber'];
    $expiry = $_POST['expiry'];
    $cvv = $_POST['cvv'];

    
    $conn->query("UPDATE payments SET 
        package='$package',
        full_name='$fullName',
        email='$email',
        card_number='$cardNumber',
        expiry_date='$expiry',
        cvv='$cvv'
        WHERE id=$id");

    header("Location: read_payment.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Payment</title>
</head>
<body>
    <h2>Edit Payment</h2>
    <form action="update_payment.php" method="post">
        <input type="hidden" name="id" value="<?php echo $payment['id']; ?>">
        
        <label for="package">Select Package:</label>
        <select id="package" name="package">
            <option value="economy" <?php if($payment['package'] == 'economy') echo 'selected'; ?>>Economy Class</option>
            <option value="business" <?php if($payment['package'] == 'business') echo 'selected'; ?>>Business Class</option>
            <option value="first" <?php if($payment['package'] == 'first') echo 'selected'; ?>>First Class</option>
        </select>

        <label for="fullName">Full Name:</label>
        <input type="text" id="fullName" name="fullName" value="<?php echo $payment['full_name']; ?>" />

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $payment['email']; ?>" />

        <label for="cardNumber">Card Number:</label>
        <input type="text" id="cardNumber" name="cardNumber" value="<?php echo $payment['card_number']; ?>" />

        <label for="expiry">Expiry Date:</label>
        <input type="month" id="expiry" name="expiry" value="<?php echo $payment['expiry_date']; ?>" />

        <label for="cvv">CVV:</label>
        <input type="password" id="cvv" name="cvv" value="<?php echo $payment['cvv']; ?>" />

        <button type="submit">Update Payment</button>
    </form>
</body>
</html>
