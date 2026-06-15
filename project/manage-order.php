<?php
session_start();
include 'conn.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Galeri Batik Batik</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="img/logo.jpg" width="150px">
        </div>
        <ul>
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="manage-order.php">Manage Orders</a></li>
            <li><a href="manage-user.php">Manage Users</a></li>
        </ul>
        <div class="button" style="margin-top: 30vmax;">
            <button type="button"><a href="#" onclick="logout()">Logout</a>
        </div>
        </div>
    <div class="main-content">
        <header>
            <h1>Orders</h1>
        </header>
        <table>
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Customer Name</th>
                    <th>Products</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example row -->
                <tr>
                    <td>TRK-HS66829GR9</td>
                    <td>John Doe</td>
                    <td>Product A, Product B, Product C</td>
                    <td>Rp. 500.000</td>
                    <td>Pending</td>
                    <td>
                        <button onclick="updateOrderStatus(1001, 'Shipped')">Sent</button>
                        <button onclick="deleteOrder(1001)">Delete</button>
                    </td>
                </tr>
                <!-- Repeat rows as necessary with PHP or other server-side code -->
            </tbody>
        </table>
    </div>

    <script>
        function updateOrderStatus(orderId, status) {
            // Placeholder for AJAX call to update order status
            console.log(Order ${orderId} status updated to ${status});
        }

        function deleteOrder(orderId) {
            if (confirm('Are you sure you want to delete this order?')) {
                // Placeholder for AJAX call to delete order
                console.log(Order ${orderId} deleted);
            }
        }

        // Logout function
        function logout() {
            sessionStorage.removeItem("profile-username");
            window.location.href = "logout.php"; // Redirect to login page
        }

    </script>
</body>
</html>