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
        <a href="#home">Home</a>
        <a href="#rooms">Rooms</a>
        <a href="facilities.php">Facilities</a>
        <a href="contactus.php">Contact Us</a>
      </nav>
    </div>
  </header>

  
  <section id="home" class="hero">
    <h2>Welcome</h2>
    <p>Your luxurious escape awaits.</p>
    <a href="#rooms" class="cta-btn">Book Now</a>
  </section>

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
  <div class="gallery-section">
        <h2><span>Our</span> Gallery</h2>
        <div class="gallery">
        <div class="gallery-item"><img src="photos/3-14.png" alt="Image 1"></div>
            <div class="gallery-item"><img src="photos/3-15.jpg" alt="Image 2"></div>
            <div class="gallery-item"><img src="photos/3-16.jpg" alt="Image 3"></div>
            <div class="gallery-item"><img src="photos/3-17.jpg" alt="Image 4"></div>
            <div class="gallery-item"><img src="photos/3-18.jpg" alt="Image 5"></div>
            <div class="gallery-item"><img src="photos/3-19.jpg" alt="Image 6"></div>
            <div class="gallery-item"><img src="photos/3-20.jpg" alt="Image 7"></div>
            <div class="gallery-item"><img src="photos/3-21.jpg" alt="Image 8"></div>
            <div class="gallery-item"><img src="photos/3-22.jpg" alt="Image 9"></div>
            <div class="gallery-item"><img src="photos/3-23.jpg" alt="Image 10"></div>
            <div class="gallery-item"><img src="photos/3-24.jpg" alt="Image 11"></div>
            <div class="gallery-item"><img src="photos/3-25.jpg" alt="Image 12"></div>
        </div>
    </div>
  
  <section id="facilities" class="facilities">
    <h2>Facilities</h2>
    <ul>
      <li>Spa & Wellness</li>
      <li>Infinity Pool</li>
      <li>Gourmet Restaurant</li>
      <li>24/7 Room Service</li>
    </ul>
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
                <div class="social-icons">
                    <a href="#"><img src="photos\phonepe-icon.png" alt="Facebook"></a>
                    <a href="#"><img src="photos\GPAY.svg" alt="TripAdvisor"></a>
                    <a href="#"><img src="photos\upi.png" alt="Instagram"></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© Copyright Designed and Developed by Internet Moguls</p>
        </div>
    </footer>

</body>
</html>
