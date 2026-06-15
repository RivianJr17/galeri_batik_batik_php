<?php
session_start();
include "conn.php";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Galeri Batik-Batik | Gallery</title>
        <link rel="stylesheet" href="gallery.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
<body>

    <body>
        <div class="header">
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <img src="img/logo.jpg" width="125px">
                </div>
                <nav>
                    <ul id = "MenuItems">
                        <li><a href="index.php">Home</a></li>
                            <li><a href="products.php">Products</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            <li><a href="location.php">Location</a></li>
                            <li><a href="<?php echo isset($_SESSION['user']) ? 'profile.php' : 'account.php'; ?>">Account</a></li>
                    </ul>
                </nav>
                <a href="cart.php">
                    <img src="img/cart.png" width="30px" height="30px">
                </a>
                <img src="img/menu.png" class="menu-icon" onclick="menutoggle()">
            </div>
        </div>
        </div>
        
        <div class="small-container">
            <div class="row">
                <h2>Gallery</h2>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail1.php">
                        <img src="img/kain1.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail2.php">
                        <img src="img/kain2.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail3.php">
                        <img src="img/kain3.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail4.php">
                        <img src="img/kain4.jpg">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail5.php">
                        <img src="img/kain5.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail6.php">
                        <img src="img/kain6.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail7.php">
                        <img src="img/kain7.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail8.php">
                        <img src="img/kain8.jpg">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail9.php">
                        <img src="img/kain9.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail10.php">
                        <img src="img/kain10.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail11.php">
                        <img src="img/kain11.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail12.php">
                        <img src="img/kain12.jpg">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail13.php">
                        <img src="img/kain13.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail14.php">
                        <img src="img/kain14.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail15.php">
                        <img src="img/kain15.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail16.php">
                        <img src="img/kain16.jpg">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail17.php">
                        <img src="img/kain17.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail18.php">
                        <img src="img/kain18.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail19.php">
                        <img src="img/kain19.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail20.php">
                        <img src="img/kain20.jpg">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail21.php">
                        <img src="img/kain21.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail22.php">
                        <img src="img/kain22.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail23.php">
                        <img src="img/kain23.jpg">
                    </a>
                </div>
                <div class="col-4">
                    <a href="product-detail24.php">
                        <img src="img/kain24.jpg">
                    </a>
                </div>
            </div>
        </div>
            

        <!-- ------footer------ -->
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

        <!-- ------ js for toggle menu ------ -->
        <script>
            var MenuItems = document.getElementById("MenuItems");

            MenuItems.style.maxHeight = "0px";

            function menutoggle(){
                if(MenuItems.style.maxHeight == "0px") {
                    MenuItems.style.maxHeight = "200px";
                }
                else {
                    MenuItems.style.maxHeight = "0px";
                }
            }
        </script>

        </body>
</html>