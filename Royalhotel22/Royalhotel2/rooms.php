<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Management</title>
  <link rel="stylesheet" href="h2.css">
</head>
<body>
  
  <header class="header">
    <div class="container">
      <h1 class="logo">RoyalHotel</h1>
      <nav class="navbar">
        <a href="h2.php">Home</a>
        <a href="rooms.php">Rooms</a>
        <a href="facilities.php">Facilities</a>
        <a href="contactus.php">Contact Us</a>
      </nav>
    </div>
  </header>
  <section id="rooms" class="rooms">
    <h2>Our Rooms</h2>
    <div class="room">
      <button class="room-btn"><a href = deluxe.php>Deluxe room </a></button>
      <p>Starting at 3000/night</p>
    </div>
    <div class="room">
      <button class="room-btn"><a href=executive.php>Executive room</a></button>
      <p>Starting at 5000/night</p>
    </div>
    <div class="room">
      <button class="room-btn"><a href=presidential.php>Presidential suite</a></button>
      <p>Starting at 8000/night</p>
    </div>
  </section>
  <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <img src="photos\logo1.avif" alt="Snow Land Logo" class="logo">
                <p>📞  +91 091160 14964 </p>
                <p>📧 <a href="mailto:udaipur@royalhotels.com">udaipur@royalhotels.com</a></p>
                <p>📍 Village-Hawala, Badi Hawala Rd,
                <br>Udaipur, Bari, Rajasthan, IN (313025)</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Accommodation</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">Dine</a></li>
                    <li><a href="#">Wellness & Spa</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Other Links</h3>
                <ul>
                    <li><a href="#">Blogs</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
                <div class="social-icons">
                    <a href="#"><img src="photos\facebooklogo.png" alt="Facebook"></a>
                    <a href="#"><img src="photos\triplogo.png" alt="TripAdvisor"></a>
                    <a href="#"><img src="photos\instagramlogo.png" alt="Instagram"></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© Copyright Designed and Developed by Internet Moguls</p>
        </div>
    </footer>

</body>
</html>
