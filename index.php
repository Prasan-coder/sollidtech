<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SolidTech - IT Solutions</title>
    <link rel="stylesheet" href="style.css">
</head>
<script>
  function toggleService(el) {
    el.classList.toggle('active');
  }
</script>


<body>

    <!-- Hero Section -->
    <section id="hero">
        <h1>SolidTech</h1>
        <p>Where we are heartfullness there.We are here to deliver top tech solutions under one roof</p>
    </section>

    <!-- About Us -->
    <section id="about">
        <h2>What we do?</h2>
        <div class="about-box">
        <p>SolidTech innovate solutions rather than doing work.We are engaging heartfull consultations for modern Tech-Solutions.
             Our mission is to simplify technology for you.</p>
</div>
    </section>

    <!-- Services -->
 <section id="services">
    <h2>Our services for you</h2>

    <div class="service" onclick="toggleService(this)">
      <div class="service-title">CCTV Setup</div>
      <div class="service-description">
        We install and configure high-resolution CCTV systems with remote viewing, motion detection, and 24x7 surveillance support.
      </div>
    </div>

    <div class="service" onclick="toggleService(this)">
      <div class="service-title">PC Installation and Setup</div>
      <div class="service-description">
        We handle installation, OS setup, driver configuration, and performance optimization for personal and business PCs.
      </div>
    </div>

    <div class="service" onclick="toggleService(this)">
      <div class="service-title">LAN Setup</div>
      <div class="service-description">
        We design and implement local area networks (LAN) including structured cabling, switches, routers, and secure IP configuration.
      </div>
    </div>

    <div class="service" onclick="toggleService(this)">
      <div class="service-title">Internet Distribution</div>
      <div class="service-description">
        We configure shared internet for buildings/offices with load balancing, router setup, Wi-Fi management, and troubleshooting support.
      </div>
    </div>
  </section>


    <!-- Book Your Consulting -->
    <section id="book">
        <h2>Book Your Consulting</h2>
        <form action="book.php" method="post">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" placeholder="Describe your issue or service requirement" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </section>

    <!-- Contact Us -->
    <section id="contact">
        <h2>Contact Us</h2>
        <p>Phone: +91 91509 07559</p>
        <p>Email: prasannasivakumar33@gmail.com</p>
        <p>Location: Chennai, Tamil Nadu</p>
    </section>

    <footer>
        <p>&copy; 2025 SolidTech. All rights reserved.</p>
    </footer>

</body>
</html>
