<?php
require 'cordinator_config.php'; 


if (isset($_GET['id'])) {
    $id = $_GET['id'];

 
    $sql = "SELECT * FROM customer WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); 
    } else {
        echo "No customer found!";
        exit;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];  
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];

  
    $sql = "UPDATE customer SET name='$name', phoneNo='$phone', email='$email', message='$message' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: http://localhost/eshan/src/cordinator_read.php"); 
        exit();  
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer Details</title>
    <link rel="stylesheet" href="cordinater.css">
    <link rel="stylesheet" href="styles/styles.css">

    <script src="js/cordinator.js"></script>
</head>
<body>

<header>
        <div class="logo">
            <a href="index.html">
            <img src="images/img.png" class="logo" alt="Air Voyager logo">
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="flightdetails.html">Flights Details</a></li>
                <li><a href="Package.html">Packages</a></li>
                <li><a href="offer.html">Offers</a></li>
                <li><a href="about.html">About Us</a></li>

            </ul>

            <div class="search-container">
                <div class="searchbox-container">
                  <input type="search" placeholder="Search" id="searchbox" />
                </div>
                <div class="sbtn-container">
                    <a href="#"><span id="sbtn" class="material-icons">search</span></a>                       
                </div>
              </div>
      

            <div class="pro-logout">
                <a href="#"><button id="probtn">Profile</button></a>
                <a href="index.html"><button id="logoutbtn">Log Out</button></a>
            </div>
        </nav>
    </header>    

    <main>
        <div class="container">
            <div class="profile">
                <div class="profile-card">
                    <div class="profile-card-items">
                        <div class="profile-card-item" id="profile-card-1">
                            <h2>First Coordinator</h2>
                            <img src="images/cordinator_dp.jpg" alt="Coordinator1 Icon">
                            <p>The coordinator typically refers to a person or tool responsible for managing and organizing various elements, ensuring smooth functionality and communication between different parts of the site. This role may involve overseeing content updates, coordinating design elements, managing user interactions, and ensuring proper integration of features like databases, forms, and media. The coordinator ensures that all components work together harmoniously to deliver a seamless user experience.</p>
                            <div class="social-icons">
                                <a href="#"><img src="images/twitter-icon.png" alt="Twitter"></a>
                                <a href="#"><img src="images/email.jpeg" alt="Email"></a>
                                <a href="#"><img src="images/facebook-icon.png" alt="Facebook"></a>
                            </div>
                        </div>
                        <div class="profile-card-item" id="profile-card-2" style="display:none;">
                            <h2>Second Coordinator</h2>
                            <img src="images/admin_img.png" alt="Coordinator2 Icon">
                            <p>The Customer Coordinator serves as the primary point of contact between the website and its users. This role is responsible for assisting customers with inquiries, troubleshooting issues, and ensuring a smooth and positive experience on the platform.</p>
                            <div class="social-icons">
                                <a href="#"><img src="images/twitter-icon.png" alt="Twitter"></a>
                                <a href="#"><img src="images/email.jpeg" alt="Email"></a>
                                <a href="#"><img src="images/facebook-icon.png" alt="Facebook"></a>
                            </div>
                        </div>
                    </div>
                    <div class="job-card-dots">
                        <span class="dot" id="dot1" onclick="showProfileCard(1)"></span>
                        <span class="dot" id="dot2" onclick="showProfileCard(2)"></span>
                    </div> 
                </div>           
            </div>

            <div class="customer-details">
                <h3>Edit Customer Details</h3>
                <form action="" method="POST"> 
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" required>

                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo $row['phoneNo']; ?>" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>

                    <label for="message">Message</label>
                    <textarea id="message" name="message" required><?php echo $row['message']; ?></textarea>

                    <button type="submit" class="submit-btn">Update</button>
                    <button type="button" class="cancel-btn" onclick="window.location.href='cordinator_read.php';">Cancel</button>
                    
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="contact">
                <img src="images/email.jpeg" alt="email" width="25" height="18">
                <a href="#">airvoyager@gmail.com</a>
                <br><br>
                <img src="images/call.jpeg" alt="call" width="25" height="18">
                <a href="#">01123454123</a>
            </div>

            <div class="sub">
                <a href="service_page.html">Our Services</a>
                <a href="termsandconditions.html">Terms and Conditions</a>
                <a href="help.html">Help</a>
            </div>

            <div class="follow">
                <span>Follow us on: </span>
                <a href="https://www.facebook.com" target="_blank">
                    <img src="images/facebook-icon.png" alt="Facebook" width="30" height="30">
                </a>
                <a href="https://www.instagram.com" target="_blank">
                    <img src="images/instagram-icon.png" alt="Instagram" width="30" height="30">
                </a>
                <a href="https://www.twitter.com" target="_blank">
                    <img src="images/twitter-icon.png" alt="Twitter" width="30" height="30">
                </a>
            </div>
        </div>
        
        <img src="images/img.png" height="10%" width="10%" class="logo">
        
        <p>&copy; 2024 Air Voyager. All Rights Reserved.</p>
    </footer>

</body>
</html>
