<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Batik Batik | Contact Us</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>

    <div class="header">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you! Please fill out the form below to get in touch.</p>
    </div>

    <!-- Contact Information Section -->
    <div class="info-container">
        <div class="info-item">
            <h3>Store Hours</h3>
            <p>Monday - Saturday: 8:00 - 18:00 WIB</p>
            <p>Sunday: Closed</p>
        </div>
        <div class="info-item">
            <h3>Contact Person</h3>
            <p>Galeri Batik Batik</p>
        </div>
        <div class="info-item">
            <h3>Contact Number</h3>
            <p>+62 813 3545 3615
            </p>
        </div>
    </div>

    <div class="contact-container">
        <form action="https://formspree.io/f/mrbzbeda" method="POST">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your Name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Your Email" required>

            <label for="Phone Number">Phone Number</label>
            <input type="text"id="Phone Number" name="Phone Number" placeholder="+62..... / 08....." required>

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="I want to make an appoinment please..." required></textarea>

            <button type="submit">Send Message</button>
            <button type="button"; style="margin-top: 10px; "><li><a href="index.php">Back to Home</a></li></button>
        </form>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <h3>Galeri Batik Batik</h3>
                <p>Preserving Tradition, Crafting Art</p>
            </div>
  
            <div class="footer-socials">
                <p>Follow Us:</p>
                <a href="#" target="_blank"><img src="img/icons8-facebook-48.png" alt="Facebook"></a>
                <a href="https://www.instagram.com/galeri_batikbatik?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank"><img src="img/icons8-instagram-48.png" alt="Instagram"></a>
                <a href="#" target="_blank"><img src="img/icons8-twitterx-48.png" alt="Twitter"></a>
                <a href="#" target="_blank"><img src="img/icons8-youtube-48.png" alt="YouTube"></a>
            </div>
  
            <div class="footer-contact">
                <p>Contact Us:</p>
                <a href="tel:+62 813 3545 3615">Phone: +62 813 3545 3615</a><br>
                <a href="mailto:info@galeribatikbatik.com">Email: info@galeribatikbatik.com</a>
            </div>
        </div>

        <div class="footer-bottom">
          <p>&copy; 2024 Galeri Batik Batik. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
