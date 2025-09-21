<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="deluxe.css">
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
        <h2>Deluxe Room</h2>
        
        <!-- Deluxe City View Room -->

        <div class="room-type">
            <div class="slideshow-container" id="city-view">
                <div class="mySlides city"><img class="room-image" src="photos/city view-1.webp"></div>
                <div class="mySlides city"><img class="room-image" src="photos/city view-2.jpg"></div>
                <div class="mySlides city"><img class="room-image" src="photos/city view-3.webp"></div>
                <a class="prev" onclick="changeSlide(-1, 'city')">&#8592;</a>
                <a class="next" onclick="changeSlide(1, 'city')">&#8594;</a>

          <h3>Deluxe City View Room</h3>
          <p>Starting at 3000/night</p>
          <p>Enjoy breathtaking views of the city skyline with modern amenities and a spacious layout.</p>
          <center>
            <li>King-sized bed with plush bedding</li>
            <li>Cityscape views</li>
            <li>Smart TV and high-speed Wi-Fi</li>
            <li>En-suite bathroom with luxury toiletries</li>
          </center>
          <a href="contact.php" class="cta-btn">Book Now</a>
            </div>
              <div class="dots-container" id="dots-city"></div>
        </div>
    
        <!-- Deluxe Ocean View Room -->
        <div class="room-type">
            <div class="slideshow-container" id="ocean-view">
                <div class="mySlides ocean"><img class="room-image" src="photos/ocean view-1.webp"></div>
                <div class="mySlides ocean"><img class="room-image" src="photos/ocean view-2.jpg.avif"></div>
                <div class="mySlides ocean"><img class="room-image" src="photos/ocean view-3.jpg"></div>
                <a class="prev" onclick="changeSlide(-1, 'ocean')">&#8592;</a>
                <a class="next" onclick="changeSlide(1, 'ocean')">&#8594;</a>

          <h3>Deluxe Ocean View Room</h3>
          <p>Starting at 3500/night</p>
          <p>Relax with stunning ocean views, premium furnishings, and personalized services.</p>
          <center>
            <li>Panoramic ocean views</li>
            <li>Private balcony</li>
            <li>King-sized bed with premium bedding</li>
            <li>24/7 room service</li>
          </center>
          <a href="contact.php" class="cta-btn">Book Now</a>
          </div>
            <div class="dots-container" id="dots-ocean"></div>
        </div>
    
        <!-- Deluxe Suite Room -->
        <div class="room-type">
            <div class="slideshow-container" id="suite-room">
                <div class="mySlides suite"><img class="room-image" src="photos/Suite Room-1.png"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Suite Room-2.jpeg"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Suite Room-3.jpg.avif"></div>
                <div class="mySlides suite"><img class="room-image" src="photos/Suite Room-4.avif"></div>
                <a class="prev" onclick="changeSlide(-1, 'suite')">&#8592;</a>
                <a class="next" onclick="changeSlide(1, 'suite')">&#8594;</a>

          <h3>Deluxe Suite Room</h3>
          <p>Starting at 4000/night</p>
          <p>A spacious suite with a separate living area, ideal for families or extended stays.</p>
          <center>
            <li>Separate living and sleeping areas</li>
            <li>Complimentary minibar and coffee maker</li>
            <li>Luxurious bathroom with bathtub</li>
            <li>Smart TV and high-speed Wi-Fi</li>
          </center>
          <a href="contact.php" class="cta-btn">Book Now</a>
          </div>
            <div class="dots-container" id="dots-suite"></div>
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
        
        let slideIndexes = { city: 1, ocean: 1, suite: 1 };
        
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
        
        setupSlides("city", "dots-city");
        setupSlides("ocean", "dots-ocean");
        setupSlides("suite", "dots-suite");
    </script>

</body>
</html>
    </body>
    </html>

