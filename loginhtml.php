

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/shanil.css">
    <script src="js/myScript.js"></script>

    <title>Air Voyager</title>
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
              </div>
      

            <div class="pro-logout">
                <a href="#"><button id="probtn">Profile</button></a>
                <a href="#"><button id="logoutbtn">Log Out</button></a>
            </div>
        </nav>
    </header>

   <div class="login-container">
        <div class="login-column">
            <h2 class="loghead1">Welcome to Air Voyager!</h2>
            <h3 class="loghead2">Login to Your Account</h3>
            <div id="error-message">
            </div>
            <div id="error-message">
                <?php
                
                session_start();
        
                if (isset($_SESSION['error'])) {
                
                    echo '<p style="color:red;">' . $_SESSION['error'] . '</p>';
            
                    unset($_SESSION['error']);
                }
                ?>
            </div>
            <form class="logform" id="loginForm" action="login.php" method="POST" onsubmit="return validateForm()">
                <label class="lable" for="username">Username</label>
                <input class="input"type="text" id="username" name="username" >
                <label class="lable" for="password">Password</label>
                <div class="password">
                    <input class="inptpass" type="password" id="password" name="password" >
                    <button type="button" id="toggle-password" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></button>
                </div>
                <a class="logfgtpw" href="forgot_passwordhtml.php">Forgot your password?</a>
                <input type="submit" value="Login">
                
            </form>
        </div>
        <div class="image-column">
            <div class="overlay">
                <div class="logreg">
                    <h3 class="reghead">New Here?</h3>
                    <p class="regpara">Sign up now and see what is the best flight for you.</p>
                    <button class="regbtn" href="src/uregister_page.php">Sign up</button>
                </div>
            </div>   
        </div>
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