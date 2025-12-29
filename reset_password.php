<?php
session_start();
if (!isset($_GET['username'])) {
    
    header("Location: forgot_password.html");
    exit();
}

$username = $_GET['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <script src="js/myScript.js"></script>
    <title>Reset Password</title>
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
                <li><a href="Packages.html">Packages</a></li>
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
                <a href="#"><button id="probtn">profile</button></a>
                <a href="index.html"><button id="logoutbtn">Log Out</button></a>
            </div>
        </nav>
    </header>

    <div class="login-container1">
        <h2>Reset Password for <?php echo htmlspecialchars($username); ?></h2>
        <form action="update_password.php" method="POST">
            <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>
            <input type="submit" value="Update Password">
        </form>
    </div>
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
