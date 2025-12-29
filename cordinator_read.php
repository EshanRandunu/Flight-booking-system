<?php
require 'cordinator_config.php'; 

$sql = "SELECT * FROM customer";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h3 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            background-color: #fff;
            color: #333;
            border: 1px solid #ddd;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 5px 10px;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background-color: #4CAF50;
            text-decoration: none;
        }
        .btn-delete {
            background-color: #f44336;
            text-decoration: none;
        }
        .btn-cordinator-page{
            text-decoration: none; 
            background-color: #001B3E;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            padding: 10px;
            transition: background-color 0.3s ease;
        }
        .btn-cordinator-page:hover{
            background-color: rgba(5, 138, 210, 0.982);
            color:white;
        }

        
        .btn-home-page{
            padding: 10px 20px;
            text-decoration: none;
            margin-left: 10px;
            background-color:#ccc;
            color:#001B3E;
            outline-color: #001B3E;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            transition: background-color 0.3s ease;
        }
        .btn-home-page:hover{
            background-color: rgba(5, 138, 210, 0.982);
            color: white;
        }


    </style>
</head>
<body>

<h3>Customer Details</h3>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ID No</th>
            <th>Name</th>
            <th>Phone No</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
          </tr>";
    
   
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['name'] . "</td>
                <td>" . $row['phoneNo'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['message'] . "</td>
                <td class='actions'>
                    <a href='http://localhost/eshan/src/cordinator_edit.php?id=" . $row['id'] . "' class='btn btn-edit'>Edit</a>
                    <a href='http://localhost/eshan/src/cordinator_delete.php?id=" . $row['id'] . "' class='btn btn-delete' onclick='return confirm(\"Are you sure you want to delete this customer?\")'>Delete</a>
                    
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<div class='no-data'>No customers found.</div>";
}
echo"<a href='cordinator.php' class='btn-cordinator-page'>Back to cordinator </a>";
echo"<a href='index.html' class='btn-home-page'>Back to Home </a>";

$conn->close();
?>



</body>
</html>
