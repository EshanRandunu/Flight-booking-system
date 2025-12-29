
<?php

 require 'oshadhadb.php';


?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment</title>
    <link rel="stylesheet" href="styles/oshadha.css" />
    <link rel="stylesheet" href="styles/styles.css">
  </head>
  <body>
  <header>
      <div class="logo">
        <a href="index.html">
          <img src="images/img.png" class="logo" alt="Air Voyager logo" />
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

    

    <div class="formcontainer">
      <h2>Payment Details</h2>
      <form action="insert_payment.php" method="post">
        <label for="package">Select Package:</label>
        <select id="package" name="package" required>
          <option value="">--Select Package--</option>
          <option value="economy">Economy Class - $299</option>
          <option value="business">Business Class - $799</option>
          <option value="first">First Class - $1499</option>
        </select>

        <label for="fullName">Full Name:</label>
        <input
          type="text"
          id="fullName"
          name="fullName"
          placeholder="John Doe"
          required
        />

        <label for="email">Email Address:</label>
        <input
          type="email"
          id="email"
          name="email"
          placeholder="john@example.com"
          required
        />

        <label for="cardNumber">Card Number:</label>
        <input
          type="text"
          id="cardNumber"
          name="cardNumber"
          placeholder="1234 5678 9012 3456"
          required
        />

        <label for="expiry">Expiry Date:</label>
        <input type="month" id="expiry" name="expiry" required />

        <label for="cvv">CVV:</label>
        <input type="password" id="cvv" name="cvv" placeholder="123" required />

        <button type="submit">Confirm Payment</button>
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

      <p>&copy; 2024 Air Voyager. All Rights Reserved.</p>
      
  </footer>
  </body>
</html>
