<?php
session_start();
include "conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Batik Batik | Ecommerce</title>
    <link rel="stylesheet" href="index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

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
        <div class="row">
            <div class="col-2">
                <h1>Galeri <br> Batik Batik</h1>
                <p>Embracing Tradition, Inspiring Fashion,<br>
                    the timeless beauty of batik, <br>
                    hand-crafted with passion and heritage.</p>
                <a href="gallery.php" class="btn">Explore Now &#8594</a>
            </div>
            <div class="col-2">
                <img src="img\IMG-20241106-WA0074.jpg" alt="">
            </div>
        </div>
    </div>
    </div>


   <!---------- featured category ------------->
    <div class="categories">
    <div class="smaal-container">
        <div class="row">
            <div class="content-card">
                <h2>The Unique Art of Batik: A Journey Through History and Heritage</h2>
                <p>Batik is more than just a fabric—it's a rich tapestry of history, 
                    culture, and artistry that traces back centuries, deeply woven into 
                    the cultural identity of Indonesia. <br>
                    <br>
                    Recognized by UNESCO as a Masterpiece of Oral and Intangible Heritage of 
                    Humanity, batik is celebrated worldwide for its intricate patterns, vibrant 
                    colors, and symbolic meanings. Each batik piece is crafted through a delicate 
                    process that combines creativity and meticulous handwork, making every item one of a kind.<br>
                    <br>
                    The origins of batik can be found in ancient Javanese culture, where artisans 
                    developed this unique dye-resist technique to create intricate designs on cloth. 
                    Traditionally, batik patterns were exclusive to royal families, symbolizing social 
                    status and spiritual beliefs. Over time, batik became more accessible, spreading 
                    from the courts of Java to the homes and daily lives of Indonesian people, and 
                    eventually capturing the hearts of admirers globally. What makes batik truly unique 
                    is the hand-drawn or stamped application of wax on fabric to create detailed designs 
                    before dyeing. This technique allows for an impressive variety of patterns, from 
                    classic floral motifs to contemporary abstract forms, each representing different 
                    regions, philosophies, and stories. No two batik pieces are ever exactly alike, 
                    making each garment a personal and expressive work of art. <br>
                    <br>
                    Today, Galeri Batik Batik continues this legacy by blending traditional techniques with modern fashion 
                    sensibilities. Each piece we offer reflects the dedication of skilled artisans who 
                    infuse every thread with the spirit of Indonesia. Discover the beauty and heritage 
                    of batik, and wear a piece of history, art, and culture wherever you</p>
            </div>
        </div>
    </div>
    
    </div>
    

    <!---------- featured products ------------->
    <div class="small-container">
        <h2>Featured Products</h2>
        <div class="row">
            <div class="col-4">
                <a href="product-detail1.php">
                    <img src="img/kain1.jpg">
                </a>
                <h4>Batik Printing</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>IDR. 150.000</p>
            </div>
            <div class="col-4">
                <a href="product-detail2.php">
                    <img src="img/kain2.jpg">
                </a>
                <h4>Batik Printing</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>IDR. 150.000</p>
            </div>
            <div class="col-4">
                <a href="product-detail3.php">
                    <img src="img/kain3.jpg">
                </a>
                <h4>Batik Printing</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>IDR. 150.000</p>
            </div>
            <div class="col-4">
                <a href="product-detail4.php">
                    <img src="img/kain4.jpg">
                </a>
                <h4>Batik Printing</h4>
                <div class="rating">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-o"></i>
                </div>
                <p>IDR. 150.000</p>
            </div>
        </div>
    </div>
    <h2 class="title">Latest Products</h2>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail5.php">
                        <img src="img/kain5.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail6.php">
                        <img src="img/kain6.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail7.php">
                        <img src="img/kain7.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail8.php">
                        <img src="img/kain8.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail9.php">
                        <img src="img/kain9.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail10.php">
                        <img src="img/kain10.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail11.php">
                        <img src="img/kain11.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail12.php">
                        <img src="img/kain12.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail13.php">
                        <img src="img/kain13.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail14.php">
                        <img src="img/kain14.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail15.php">
                        <img src="img/kain15.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail16.php">
                        <img src="img/kain16.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
            </div>
        </div>
        <!-- --------Testimonial--------- -->
        <div class="testimonial">
            <div class="small-container">
                <div class="row">
                    <div class="col-3">
                        <i class="fa fa-quote-left"></i>
                        <p>Denny Lie<br>
                            Banyak pilihan batik. Harga murah,  kualitas 👍👍👍 …
                        </p>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                    </div>
                    <div class="col-3">
                        <i class="fa fa-quote-left"></i>
                        <p>Win,Era and Celine Vlog <br>
                            Lengkap dan bagus
                        </p>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                    </div>
                    <div class="col-3">
                        <i class="fa fa-quote-left"></i>
                        <p>Kent Carol <br>
                            Bagus banget batiknya, trusted banget tokonya atas barangnya
                        </p>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Section -->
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
