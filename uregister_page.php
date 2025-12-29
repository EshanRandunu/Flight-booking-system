<?php
include 'php/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Voyager</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/sadipa.css">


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
	
	<div class="d1">
	<h1 class="raccount">Register User Account</h1>
	<div class="d1a">
	
	<div class="d1a1">
	
    <form action="php/user.php" method="POST" id="myform" >

    <input placeholder="ID number" type="text" name="id" class="input" id="id" required>
    <br><br>

	<input placeholder="First Name:" type="text" name="fname" class="input" id="fname" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Last Name:" type="text" name="lname" class="input" id="lname" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Age:" type="Number" name="age" class="input" id="age" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Mobile:" type="Number" name="mobile" class="input" id="mobile" required>
    &nbsp;&nbsp;&nbsp;
	
	<input placeholder="Email:" type="text" name="email" class="input" id="email" required>
	<br><br>
	
	<input placeholder="Address:" type="text" name="address" class="input" id="address" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Country:" type="text" name="country" class="input" id="country" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Visa Type:" type="text" name="vtype" class="input" id="vtype" required>
	<br><br>
	
	<input placeholder="User Name:" type="text" name="uname" class="input" id="uname" required>
	&nbsp;&nbsp;&nbsp;
	
	<input placeholder="Password:" type="Password" name="password" class="input" id="password" required minlength="6">
	&nbsp;&nbsp;&nbsp;
	
	
	<select class="input" name="gender" id="gender" required>
	<option value="">Select Gender:</option>
	<option value="male">Male</option>
	<option value="female">Female</option>
	</select>
	<br><br>
	
	<button type="submit" value="Submit" class="button1">Submit</button>
	<button type="Submit" value="Cancel" class="button1">Cancel</button>
    <br><br><br><a href='php/read.php' style='text-decoration: none; color: #007bff;'>Click here to view your submission.</a>
	
	</form>
    <div id="errorMessages"></div>

    <script src="js\script1.js"> </script>
	</div>
	<div class="d1a2">
	<img src="images\profile.jpeg" alt="profile image" class="img11">
	</div>

    </div>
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
                <a href="service.html">Our Services</a>
                <a href="terms.html">Terms and Conditions</a>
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

        <p>&copy; 2024 Air Voyager. All Rights Reserved.</p>
        
    </footer>
	
</body>
</html>