<?php
session_start();
include 'conn.php'; // Ensure this file exists with database connection

// Fetch product details dynamically
$product_id = 3; // Hardcoded for this example, ideally would come from URL parameter
$query = "SELECT * FROM product WHERE product_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Galeri Batik-Batik</title>
        <link rel="stylesheet" href="product-detail.css">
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
                        <ul id="MenuItems">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="products.php">Products</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            <li><a href="location.php">Location</a></li>
                            <li><a href="account.php">Account</a></li>
                        </ul>
                    </nav>
                    <a href="cart.php">
                        <img src="img/cart.png" width="30px" height="30px">
                    </a>
                    <img src="img/menu.png" class="menu-icon" onclick="menutoggle()">
                </div>
            </div>
        </div>
        <!-- -----single product details----- -->
        <div class="small-container single-product">
        <div class="row">
            <div class="col-2">
                <img src="img/<?php echo $product['product_picture']; ?>.jpg" width="100%">
            </div>
            <div class="col-3">
                <p>Home / Kain</p>
                <h1><?php echo $product['product_name']; ?></h1>
                <h4>Rp <?php echo number_format($product['product_price'], 0, ',', '.'); ?></h4>
                
                <input type="number" value="1" min="1" id="product-quantity" onchange="validateQuantity(this)">
                <a href="#" class="btn" onclick="addToCart('<?php echo $product['product_name']; ?>', <?php echo $product['product_price']; ?>, document.getElementById('product-quantity').value, '<?php echo $product['product_picture']; ?>')">Add To Cart</a>

                <h3>Product Details <i class="fa fa-indent"></i></h3>
                <br>
                <p>Ukuran 240cm X 115cm</p>
            </div>
        </div>
    </div>
        <!-- -----title----- -->
         <div class="small-container">
            <div class="row row-2">
                <h2>Related Products</h2>
                <p>View More</p>
            </div>
         </div>
         <!-- -----prodducts----- -->
        <div class="small-container">
            <div class="row">
                
            </div>
            <div class="row">
                <div class="col-4">
                    <a href="product-detail5.php">
                        <img src="img/kain5.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail6.php">
                        <img src="img/kain6.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star-half-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail7.php">
                        <img src="img/kain7.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star-half-o" aria-hidden="true"></i>
                    </div>
                    <p>Rp 150.000,00</p>
                </div>
                <div class="col-4">
                    <a href="product-detail4.php">
                        <img src="img/kain4.jpg">
                    </a>
                    <h4>Batik Printing</h4>
                    <div class="rating">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                        <i class="fa fa-star-o" aria-hidden="true"></i>
                    </div>
                    <p>Rp 150.000,00</p>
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

            function validateQuantity(input) {
                if (input.value < 1) {
                    input.value = 1; // Set to minimum value of 1
                }
            }
            
            function addToCart(productName, price, quantity, productPicture) {
            if (!<?php echo isset($_SESSION['user']) ? 'true' : 'false' ?>) {
                alert('Please login first!');
                window.location.href = 'account.php';
                return;
            }

            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=<?php echo $product_id ?>&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert(productName + ' has been added to your cart!');
                    // Update local storage for UI
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    const existingProduct = cart.find(item => item.product_id === <?php echo $product_id ?>);
                    if (existingProduct) {
                        existingProduct.quantity += parseInt(quantity);
                    } else {
                        cart.push({ 
                            product_id: <?php echo $product_id ?>,
                            name: productName, 
                            price: price, 
                            quantity: parseInt(quantity),
                            image: `img/${productPicture}.jpg`
                        });
                    }
                    localStorage.setItem('cart', JSON.stringify(cart));
                } else {
                    alert('Error: ' + (data.message || 'Failed to add to cart'));
                }
            });
        }
        </script>

        </body>
    </html>