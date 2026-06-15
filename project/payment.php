<?php
session_start();
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('location:account.php');
    exit();
}

$user_id = $_SESSION['user']['user_id'];

// Fetch cart items for the current user's pending transaction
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
        <title>Galeri Batik-Batik | Payment</title>
        <link rel="stylesheet" href="payment.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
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
                        <li><a href="<?php echo isset($_SESSION['user']) ? 'profile.php' : 'account.php'; ?>">Account</a></li>
                    </ul>
            </nav>
            <a href="cart.html">
                <img src="img/cart.png" width="30px" height="30px">
            </a>
            <img src="img/menu1.png" class="menu-icon" onclick="menutoggle()">
        </div>
    </div>
    </div>
    
    <div class="payment-container">
        <div class="order-summary">
            <h2>Order Summary</h2>
            <table id="cart-items">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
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
                        <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="payment-details">
            <h2>Payment Details</h2>
            <form id="payment-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" required></textarea>
                </div>
                <div class="form-group">
                    <label for="post-code">Post Code</label>
                    <input type="text" id="post-code" name="Post Code" placeholder=" Example: 61252" required>
                </div>
                <div class="form-group">
                    <label for="payment-method">Order Payment Receipt</label>
                    <input type="file" id="imageInput" accept="image/*" onchange="uploadToGoogleDrive()">
                </div>
         	    <input type="hidden" id="total-amount" name="total_amount" value="<?php echo $total; ?>">
                <input type="hidden" id="subtotal" name="subtotal" value="<?php echo $total_subtotal; ?>">
                <button type="submit" class="payment-button">Proceed to Payment</button>
            </form>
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
        // Function to generate unique transaction ID
        function generateTransactionId() {
            const timestamp = Date.now();
            const randomPart = Math.random().toString(36).substring(2, 10);
            return `TRX-${timestamp}-${randomPart}`;
        }

        var MenuItems = document.getElementById("MenuItems");

        MenuItems.style.maxHeight = "0px";

        function menutoggle(){
            if(MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px";
            } else {
                MenuItems.style.maxHeight = "0px";
            }
        }

        function displayCart() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let cartItemsContainer = document.getElementById('cart-items');
            let subtotal = 0;

            cartItemsContainer.innerHTML = `
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            `;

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
                                </div>
                            </div>
                        </td>
                        <td>${item.quantity}</td>
                        <td>Rp ${subtotalPrice.toLocaleString()}</td>
                    </tr>
                `;
            });

            document.getElementById('subtotal-price').innerText = `Rp ${subtotal.toLocaleString()}`;
            document.getElementById('total-price').innerText = `Rp ${(subtotal + 50000).toLocaleString()}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
    const paymentForm = document.getElementById('payment-form');
    if (paymentForm) {
        paymentForm.addEventListener('submit', processPayment);
    }
});

function processPayment(e) {
    e.preventDefault();

    // Validasi form
    const name = document.getElementById('name').value;
    const address = document.getElementById('address').value;
    const postCode = document.getElementById('post-code').value;
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (!name || !address || !postCode) {
        Swal.fire({
            icon: 'error',
            title: 'Data Tidak Lengkap',
            text: 'Harap lengkapi semua data pembayaran'
        });
        return;
    }

    // Hitung total
    const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    const total = subtotal + 50000;

    // Kirim data ke server
    const formData = new FormData();
    formData.append('name', name);
    formData.append('address', address);
    formData.append('post_code', postCode);
    formData.append('cart_items', JSON.stringify(cart));
    formData.append('subtotal', subtotal);
    formData.append('total', total);

    fetch('process_transaction.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.status === 'success') {
            localStorage.removeItem('cart');
            Swal.fire({
                icon: 'success',
                title: 'Pembayaran Berhasil',
                text: `Nomor Transaksi: ${result.transaction_id}`
            }).then(() => {
                window.location.href = 'cart.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Gagal',
                text: result.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: 'Terjadi kesalahan saat memproses pembayaran'
        });
    });
}
    </script>

<script>
    async function uploadToGoogleDrive() {
        const imageFile = document.getElementById('imageInput').files[0];
        
        // Buat FormData untuk mengirim file
        const formData = new FormData();
        formData.append('file', imageFile);
    
        try {
            const response = await fetch('/api/upload-to-drive', {
                method: 'POST',
                body: formData
            });
    
            const result = await response.json();
            if (result.success) {
                alert('Gambar berhasil diunggah ke Google Drive');
                console.log('File URL:', result.fileUrl);
            } else {
                alert('Gagal mengunggah gambar');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }
    </script>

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