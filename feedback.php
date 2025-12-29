

<?php
include 'connect5.php';
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $number = $_POST['number'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO `neshan` (name, email, address, number, subject, message) VALUES ('$name', '$email', '$address', '$number', '$subject', '$message')";
    $result = mysqli_query($con, $sql);
    if($result){
        header("Location:display5.php");
        exit();  
    } else {
        die(mysqli_error($con));
        echo "error";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="js/feedback.js"></script>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/feedback.css">

    <title>Feedback</title>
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



    <div>
        <h1 class="one">Feedback</h1>
        <hr>
        <form method="post">
        <div class="two">
            <label>Full Name</label><br>
            <input type="text" value="" id="tone" name="name" autocomplete="off" required>

            <label>Email</label><br>
            <input type="email" value="" id="tone" name="email" autocomplete="off"required>

            <label>Address</label><br>
            <input type="text" value="" id="tone" name="address" autocomplete="off" required>

            <label>Contact Number</label><br>
            <input type="tel"  value="" id="tone" name="number" autocomplete="off" required>

            <label>Subject</label><br>
            <input type="text" value="" id="tone" name="subject" autocomplete="off" required>

            <label>Message</label><br>
            <textarea id="subject" name="message" placeholder="Write something.." style="height:200px; width:100%;"></textarea>
           
            <button class="btn btn1" type="submit" name="submit" onclick="onAction();">submit</button>
            <button class="btn btn1"onclick="cancelAction();">Cancel</button>
        </div>
    </form>
    </div>


    <footer>
        <div class="footer-content">
            
            <div class="contact">
                <img src="images/email.jpeg" alt="email" width="25" height="18">
                <a href="#">airvoyager@gmail.com
                </a>
                <br><br>
                <img src="images/call.jpeg" alt="email" width="25" height="18">
                <a href="#">01123454123
                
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
                    <img src="images/instagram-icon.png" alt="instagram" width="30" height="30">
                </a>
                <a href="https://www.twitter.com" target="_blank">
                    <img src="images/twitter-icon.png" alt="twitter" width="30" height="30">
                </a>
            </div>
            
            
            
        </div>
        <img src="images/img.png" height="10%" width="10%" class="logo">

        
        <div class="feedback">
            <h2><a href="feedback.php">Feedback</a></h2>

            </a>
        </div>
        <p>&copy; 2024 Air Voyager. All Rights Reserved.</p>

    </footer>
    
</body>
</html>
