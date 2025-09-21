<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="executive.css">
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
    <section class="room-details-page">
    <h2>Executive Rooms</h2>

  <div class="room-type">
    <div class="slideshow-container" id="suite-room">
                <div class="mySlides suite"><img class="room-image" src="photos/Executive Suite-1.jpg.avif"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Executive Suite-2.jpg"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Executive Suite-3.jpg"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Executive Suite-4.jpg.avif"></div>
                <a class="prev" onclick="changeSlide(-1, 'suite')">&#8592;</a>
                <a class="next" onclick="changeSlide(1, 'suite')">&#8594;</a>

      <h3>Executive Suite</h3>
      <p>Starting at 5000/night</p>
      <p>Experience premium comfort with spacious living areas, perfect for business travelers.</p>
      <center>
        <li>Separate living and sleeping areas</li>
        <li>Complimentary minibar and coffee maker</li>
        <li>Access to executive lounge</li>
      </center>
      <a href="executivebook.php" class="cta-btn">Book Now</a>
      </div>
        <div class="dots-container" id="dots-suite"></div>
    </div>

    <div class="room-type">
      <div class="slideshow-container" id="Balcony-Room">
                <div class="mySlides Balcony"><img class="room-image" src="photos/Executive Balcony-1.webp"></div>
                <div class="mySlides Balcony"><img class="room-image" src="photos/Executive Balcony-2.webp"></div>
                <div class="mySlides Balcony"><img class="room-image" src="photos/Executive Balcony-3.webp"></div>
                <a class="prev" onclick="changeSlide(-1, 'Balcony')">&#8592;</a>
                <a class="next" onclick="changeSlide(1, 'Balcony')">&#8594;</a>
      <h3>Executive Balcony Room</h3>
      <p>Starting at 6000/night</p>
      <p>Luxurious room with a private balcony and exclusive amenities for business and leisure.</p>
      <center>
        <li>Private balcony with scenic views</li>
        <li>Dedicated workspace and high-speed Wi-Fi</li>
        <li>24/7 concierge service</li>
      </center>
      <a href="executivebook.php" class="cta-btn">Book Now</a>
      </div>
        <div class="dots-container" id="dots-Balcony"></div>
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

    <script>
        function setupSlides(slideClass, dotContainerId) {
            let slides = document.getElementsByClassName(slideClass);
            let dotContainer = document.getElementById(dotContainerId);
            let dots = [];
            for (let i = 0; i < slides.length; i++) {
                let dot = document.createElement("span");
                dot.classList.add("dot");
                dot.onclick = function() { showSlide(i + 1, slideClass); };
                dotContainer.appendChild(dot);
                dots.push(dot);
            }
            showSlide(1, slideClass);
            setInterval(() => changeSlide(1, slideClass), 3000);
        }
        
        let slideIndexes = { suite: 1, Balcony: 1 };
        
        function showSlide(n, slideClass) {
            let slides = document.getElementsByClassName(slideClass);
            let dots = document.getElementById("dots-" + slideClass).getElementsByClassName("dot");
            if (n > slides.length) slideIndexes[slideClass] = 1;
            if (n < 1) slideIndexes[slideClass] = slides.length;
            for (let slide of slides) slide.style.display = "none";
            for (let dot of dots) dot.classList.remove("active");
            slides[slideIndexes[slideClass] - 1].style.display = "block";
            dots[slideIndexes[slideClass] - 1].classList.add("active");
        }
        
        function changeSlide(n, slideClass) {
            showSlide(slideIndexes[slideClass] += n, slideClass);
        }
        
        setupSlides("suite", "dots-suite");
        setupSlides("Balcony", "dots-Balcony");
    </script>


</body>
</html>
