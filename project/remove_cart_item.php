<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    header('location:account.php');
    exit;
}

// Check if request is to remove all cart items
if (isset($_POST['remove_all_cart']) && $_POST['remove_all_cart'] == 'true') {
    $user_id = $_SESSION['user_id']; // Assuming you store user_id in session
    
    $query = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        echo "All cart items removed successfully";
        exit;
    } else {
        echo "Error removing cart items";
        exit;
    }
}

// Existing single item removal logic remains the same
if (isset($_GET['cart_id'])) {
    $cart_id = $_GET['cart_id'];
    
    $query = "DELETE FROM cart WHERE cart_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $cart_id);
    
    if ($stmt->execute()) {
        header('location:cart.php');
    } else {
        echo "Error removing item from cart";
    }
} else {
    header('location:cart.php');
}
?>