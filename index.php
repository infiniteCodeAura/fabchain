<?php
session_start();
include('connection.php');
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FabChain -F</title>
    <link rel="stylesheet" href="./style.css" />
    <link rel="icon" href="./Images/logo1.png" type="image/x-icon">
    <script
      src="https://kit.fontawesome.com/9a11afd28c.js"
      crossorigin="anonymous"
    ></script>
  </head>
  <body>
    <div class="site" id="page">
      <header>
        <div class="header-top">
          <ul>
            <li><a href="./CustomerRegister.php">Sign Up</a></li>
            <li><a href="./CustomerLogin.php">Login</a></li>
            <li><a href="./profile.php">My Profile</a></li>
          </ul>
        </div>

        <div class="header-nav">
          <div class="logo">
            <img src="./Images/logo1.PNG" alt="logo" />
          </div>

          <div class="nav-bar">
            <ul>
              <li><a href="./index.php">Home</a></li>
              <li><a href="./cotton.php">Cotton</a></li>
              <li><a href="./linen.php">Linen</a></li>
              <li><a href="./wool.php">Wool</a></li>
              <li><a href="./addToCart.php">Mycart</a></li>
              <!-- AI RECOMMENDATIONS ADDED HERE -->
              <li><a href="./test_recommendations.php">AI Recommendations</a></li>
            </ul>
          </div>
        </div>

        <div class="header-main">
          <form action="" class="search" method="post">
            <span class="icon-large"
              ><i class="fa-solid fa-magnifying-glass"></i
            ></span>
            <input type="search" name="search_query" placeholder="Search for Fabrics" />
            <button type="submit">Search</button>
          </form>
        </div>
      </header>

      <main>
        <div class="slider">
          <div class="slide">
            <div class="object-cover">
              <img src="./Images/hemp.jpeg" alt="slider1" />
            </div>
            <div class="text-content">
              <h4>Warmth with Elegance<br />Cotton</h4>
              <h2 class="text">
                <span>Weaving discounts into every thread</span><br /><span>Unbeatable prices</span>
              </h2>
              <a href="./cotton.php">Shop Now</a>
            </div>
          </div>

          <div class="slide">
            <div class="object-cover">
              <img src="./Images/cotton.jpeg" alt="slider2" />
            </div>
            <div class="text-content">
              <h4>Crafted to Perfection <br />Fabrics</h4>
              <h2 class="text">
                <span>Top-Tier Fabrics</span><br /><span
                  >Unbeatable Price</span
                >
              </h2>
              <a href="./linen.php">Shop Now</a>
            </div>
          </div>

          <div class="slide">
            <div class="object-cover">
              <img src="./Images/linen.jpeg" alt="slider3" />
            </div>
            <div class="text-content">
              <h4>Luxury Standard <br />Wool</h4>
              <h2 class="text">
                <span>Nepal's Finest Quality Wool</span><br /><span>Crafting Nepal's Best</span>
              </h2>
              <a href="./wool.php">Shop Now</a>
            </div>
          </div>

          <div class="slide">
            <div class="object-cover">
              <img src="./Images/wool.jpeg" alt="slider4" />
            </div>
            <div class="text-content">
              <h4>The Warmth of Nepals Best Wool<br />Fabrics</h4>
              <h2 class="text">
                <span>Nepal's Finest Quality Wool</span><br/><span>Curated Organically</span
                >
              </h2>
              <a href="./cotton.php">Shop Now</a>
            </div>
          </div>

          <div class="btn">
            <a class="prev" onclick="nextimage(-1)">&#10094;</a>
            <a class="next" onclick="nextimage(1)">&#10095;</a>
          </div>

          <div class="dots">
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
            <span class="dot" onclick="currentSlide(4)"></span>
          </div>
        </div>

        <div class="features">
          <div class="sectop">
            <h2><span class="circle"></span><span>Featured Fabrics</span></h2>
          </div>

          <div class="products">
            <div class="item">
              <div class="thumbnail">
                <a href="cotton.php"><img src="./Images/cotton.jpeg" alt="fabric"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,348)</span>
                </div>
                <h3><a href="cotton.php">Cotton- Everyday Comfort Soft, versatile, and durable</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="cotton.php"><img src="./Images/wool.jpeg" alt="fabrics"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(3,893)</span>
                </div>
                <h3><a href="cotton.php">Wool- Warmth with Elegance</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="cotton.php"><img src="./Images/pashmina.jpeg" alt="hero"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,548)</span>
                </div>
                <h3><a href="cotton.php"></a>Pashima- The Soft Touch of Luxury</h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="linen.php"><img src="./Images/silk.jpeg" alt="linen"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,321)</span>
                </div>
                <h3><a href="linen.php">Luxury & Traditional Fabrics</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="linen.php"><img src="./Images/wool.jpeg" alt="linen"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,948)</span>
                </div>
                <h3><a href="linen.php">From Wool to Pashmina</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="wool.php"><img src="./Images/hemp.jpeg" alt="saree"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(2,548)</span>
                </div>
                <h3><a href="wool.php">Hemp- Eco-Friendly Strength</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="wool.php"><img src="./Images/linen.jpeg" alt="wool"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,671)</span>
                </div>
                <h3><a href="wool.php">Linen- Light And Breathable</a></h3>
              </div>
            </div>

            <div class="item">
              <div class="thumbnail">
                <a href="cotton.php"><img src="./Images/dhaka.jpeg" alt="fabric"></a>
              </div>

              <div class="content">
                <div class="rating">
                  <div class="stars"></div>
                  <span class="mini-text">(1,571)</span>
                </div>
                <h3><a href="cotton.php">Dhaka- Heritage in Every Thread </a></h3>
              </div>
            </div>
          </div>
        </div>
      </main>

      <footer>
        <div class="widgets">
            <div class="flexwrap">
              <div class="row">
                <div class="item mini-links">
                  <h4>Contact Us</h4>
                  <ul class="flexcol">
                    <li><a href="./profile.php">Your Account</a></li>
                    <li><a href="./myOrder.php">Your Order</a></li>
                    <li><a href="contact.php">Contact</a></li>
                  </ul>
                </div>
              </div>

              <div class="row">
                <div class="item mini-links">
                  <h4>About Us</h4>
                  <ul class="flexcol">
                    <li><a href="#">Company info</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Policies</a></li>
                    <li><a href="#">Customer Reviews</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        
       <div class="footer-info">
          <div class="wrapper">
            <div class="flexcol">
              <div class="logo">
                <img src="./Images/logo1.png" alt="">
              </div>
              <div class="socials">
                <ul class="flexitem">
                  <li><a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a></li>
                  <li><a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a></li>
                  <li><a href="https://www.linkedin.com/"><i class="fa-brands fa-linkedin"></i></a></li>
                  <li><a href="https://twitter.com/"><i class="fa-brands fa-twitter"></i></a></li>
                </ul>
              </div>
            </div>
            <p class="mini-text">Copyright 2025 &#169;. Pratik & Ashish . Fabchain All rights reserved</p>
          </div>
        </div>
      </footer>
    </div>

    <script>
      var imageno = 1;
      displayimg(imageno);

      function nextimage(n) {
        displayimg((imageno += n));
      }

      function currentSlide(n) {
        displayimg((imageno = n));
      }

      function displayimg(n) {
        var i;
        var images = document.getElementsByClassName("slide");
        var dots = document.getElementsByClassName("dot");

        if (n > images.length) {
          imageno = 1;
        }

        if (n < 1) {
          imageno = images.length;
        }

        for (i = 0; i < images.length; i++) {
          images[i].style.display = "none";
        }

        for (i = 0; i < dots.length; i++) {
          dots[i].className = dots[i].className.replace("active", "");
        }

        images[imageno - 1].style.display = "block";
        dots[imageno - 1].className += " active";
      }
    </script>
  </body>
</html>