<!-- ABOUT SECTION -->
<section class="about-section">

  <div class="about-container">

    <!-- Left Image -->
    <div class="about-image">
      <img src="images/about1.jpg" alt="">
    </div>

    <!-- Right Content -->
    <div class="about-content">
      <h2>About Élégance</h2>
      <div class="underline"></div>

      <p>
        Founded in 2026, Élégance is a premier Pakistani fashion
        boutique dedicated to showcasing the finest traditional and
        modern wear.
      </p>

      <p>
        We celebrate Pakistan’s rich textile heritage and craftsmanship.
        Our collections feature exquisite embroidery, luxurious fabrics,
        and timeless designs.
      </p>

      <!-- Features -->
      <div class="about-features">

        <div class="feature-box">
          <h3>Handcrafted</h3>
          <span>Embroidery</span>
        </div>

        <div class="feature-box">
          <h3>Pakistani</h3>
          <span>Designers</span>
        </div>

      </div>
      <button onclick="window.location.href='about.php'">Learn More →</button>
    </div>

  </div>

</section>



<!-- FONT AWESOME CDN -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<section class="why-section">

  <h2>Why Choose Us</h2>
  <div class="underline"></div>

  <div class="why-container">

    <div class="why-box">
      <div class="icon">
        <i class="fa-regular fa-box"></i>
      </div>
      <h3>Free Delivery</h3>
      <p>All across Pakistan</p>
    </div>

    <div class="why-box">
      <div class="icon">
        <i class="fa-regular fa-star"></i>
      </div>
      <h3>Premium Quality</h3>
      <p>Authentic Pakistani designers</p>
    </div>

    <div class="why-box">
      <div class="icon">
        <i class="fa-regular fa-user"></i>
      </div>
      <h3>Custom Tailoring</h3>
      <p>Perfect fit guaranteed</p>
    </div>

    <div class="why-box">
      <div class="icon">
        <i class="fa-regular fa-heart"></i>
      </div>
      <h3>Handcrafted</h3>
      <p>Traditional artisan work</p>
    </div>

  </div>

</section>



<!-- TESTIMONIAL SECTION -->
<section class="testimonial-section">

  <h2>What Our Clients Say</h2>
  <div class="underline"></div>

  <div class="testimonial-container">

    <div class="testimonial-card">
      <div class="stars">★★★★★</div>
      <p>
        I got my bridal dress from Élégance and it was absolutely perfect!
      </p>
      <h4>Ayesha Khan</h4>
      <span>Bride 2025</span>
    </div>

    <div class="testimonial-card">
      <div class="stars">★★★★★</div>
      <p>
        Best place for Pakistani designer wear. Quality is outstanding.
      </p>
      <h4>Fatima Ahmed</h4>
      <span>Fashion Enthusiast</span>
    </div>

    <div class="testimonial-card">
      <div class="stars">★★★★★</div>
      <p>
        Their mehndi collection is amazing! Highly recommended.
      </p>
      <h4>Zara Malik</h4>
      <span>Happy Customer</span>
    </div>

  </div>

</section>



<!-- CONTACT SECTION -->
<section class="contact-section">

  <div class="contact-container">

    <!-- Left -->
    <div class="contact-info">

      <h2>Visit Our Boutique</h2>
      <div class="underline"></div>

      <div class="info-box">
        <h4>Address</h4>
        <p>F-7 Markaz, Islamabad, Pakistan</p>
      </div>

      <div class="info-box">
        <h4>Phone</h4>
        <p>+92 312 3456789</p>
      </div>

      <div class="info-box">
        <h4>Email</h4>
        <p>info@elegance.com</p>
      </div>

      <div class="info-box">
        <h4>Store Hours</h4>
        <p>Monday - Friday: 10 AM - 8 PM</p>
        <p>Saturday: 10 AM - 6 PM</p>
      </div>

    </div>

    <!-- Right -->
    <div class="contact-form">

      <h3>Send Us a Message</h3>

      <form method="post">

        <input type="text" placeholder="Your Name">

        <input type="email" placeholder="Your Email">

        <textarea placeholder="Your Message"></textarea>

        <button type="submit">Send Message</button>
      </form>
 <?php if($_SERVER["REQUEST_METHOD"] == "POST") echo "<p style='color:green;'>Message sent successfully!</p>"; ?>
    </div>

  </div>

</section>



<!-- FOOTER -->
<footer>

  <div class="footer-container">

    <div class="footer-box">
      <h2>ÉLÉGANCE</h2>
      <p>Timeless elegance meets contemporary style.</p>
    </div>

    <div class="footer-box">
      <h3>Shop</h3>
  
      <a href="#">Collections</a>
      
    </div>

    <div class="footer-box">
      <h3>Customer Care</h3>
      <a href="shipping.php">Shipping Info</a>
      <a href="return.php">Returns</a>
    </div>

    <div class="footer-box">
      <h3>Newsletter</h3>
      <input type="email" placeholder="Your email">
    </div>

  </div>

  <div class="footer-bottom">
    © 2026 Élégance Fashion Boutique. All rights reserved.
  </div>

</footer>