<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    header('location:account.php');
    // exit();
}

$user_id = $_SESSION['user']['user_id'];

// Get all cart items for the current user's pending transaction
$query = "SELECT c.cart_id, c.total_product, c.total_price, 
                 p.product_id, p.product_name, p.product_price, p.product_picture 
          FROM cart c
          JOIN product p ON c.product_id = p.product_id
          JOIN transaction t ON c.transaction_id = t.transaction_id
          WHERE t.user_id = ? AND t.status = 'pending'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);

// Calculate total subtotal
$total_subtotal = array_sum(array_column($cart_items, 'total_price'));
$shipping = 50000;
$total = $total_subtotal + $shipping;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Galeri Batik-Batik | cart</title>
        <link rel="stylesheet" href="cart.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
<body>

<script>
        // Remove the previous login check script
        document.addEventListener("DOMContentLoaded", function () {
            // Retrieve user information from session
            const currentUser = <?php echo json_encode($_SESSION['user']); ?>;
            
            // Optional: Display user information if needed
            if (currentUser) {
                // You can add code to display user info if required
                console.log("User logged in:", currentUser.username);
            }
        });

        // Rest of the existing JavaScript remains the same
    </script>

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
    
    <!-- Cart items details -->
    <div class="small-container cart-page">
        <table id="cart-items">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php foreach($cart_items as $item): ?>
                <tr>
                    <td>
                        <div class="cart-info">
                            <img src="img/<?php echo $item['product_picture']; ?>.jpg" alt="<?php echo $item['product_name']; ?>">
                            <div>
                                <p><?php echo $item['product_name']; ?></p>
                            </div>
                        </div>
                    </td>
                    <td><?php echo $item['total_product']; ?></td>
                    <td>Rp <?php echo number_format($item['product_price'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($item['total_price'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="remove_cart_item.php?cart_id=<?php echo $item['cart_id']; ?>" onclick="return confirm('Are you sure you want to remove this item?');">Remove</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="total-price">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>Rp <?php echo number_format($total_subtotal, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td>Shipping</td>
                    <td>Rp 50.000</td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td>Rp <?php echo number_format($total_subtotal + 50000, 0, ',', '.'); ?></td>
                </tr>
            </table>
        </div>
        <div class="payment-actions">
            <br><button class="payment-button"><li><a href="payment.php">Payment</a></li></button>
        </div>
    </div>
    
    <!-- Footer -->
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
                <a href="tel:+15551234567">Phone: +1 (555) 123-4567</a><br>
                <a href="mailto:info@galeribatikbatik.com">Email: info@galeribatikbatik.com</a>
            </div>
        </div>

        <div class="footer-bottom">
          <p>&copy; 2024 Galeri Batik Batik. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Remove the previous login check script
        document.addEventListener("DOMContentLoaded", function () {
            // Retrieve user information from session
            const currentUser = <?php echo json_encode($_SESSION['user']); ?>;
            
            // Optional: Display user information if needed
            if (currentUser) {
                // You can add code to display user info if required
                console.log("User logged in:", currentUser.username);
            }
        });

        // Rest of the existing JavaScript remains the same
    </script>

    <!-- JavaScript for Toggle Menu and Cart Management -->
    <script>
        var MenuItems = document.getElementById("MenuItems");

        MenuItems.style.maxHeight = "0px";

        function menutoggle(){
            if(MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px";
            } else {
                MenuItems.style.maxHeight = "0px";
            }
        }

        function addToCart(name, price, image) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // Cek apakah produk sudah ada di keranjang
        let existingItem = cart.find(item => item.name === name);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            // Tambahkan produk dengan nama, harga, kuantitas, dan path gambar
            cart.push({ name, price, quantity: 1, image });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        }

        function displayCart() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let cartItemsContainer = document.getElementById('cart-items');
            let subtotal = 0;

            cartItemsContainer.innerHTML = 
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            ;

            cart.forEach(item => {
                const subtotalPrice = item.price * item.quantity;
                subtotal += subtotalPrice;

                cartItemsContainer.innerHTML += `
                    <tr>
                        <td>
                            <div class="cart-info">
                                <img src="${item.image}" alt="">
                                <div>
                                    <p>${item.name}</p>
                                    <small>Price: Rp ${item.price.toLocaleString()}</small>
                                    <br>
                                    <a href="#" onclick="removeFromCart('${item.name}')">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td><input type="number" value="${item.quantity}" min="1" onchange="updateQuantity('${item.name}', this.value)"></td>
                        <td>Rp ${subtotalPrice.toLocaleString()}</td>
                    </tr>
                `;
            });

            document.getElementById('subtotal-price').innerText = `Rp ${subtotal.toLocaleString()}`;
            document.getElementById('total-price').innerText = `Rp ${(subtotal + 50000).toLocaleString()}`;
        }

        function updateQuantity(name, quantity) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            let item = cart.find(item => item.name === name);
            if (item) {
                item.quantity = parseInt(quantity);
                if (item.quantity <= 0) {
                    cart = cart.filter(item => item.name !== name);
                }
                localStorage.setItem('cart', JSON.stringify(cart));
                displayCart();
            }
        }

        function removeFromCart(name) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            cart = cart.filter(item => item.name !== name);
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
        }

        // Load cart items on page load
        window.onload = displayCart;
    </script>

</body>
</html>