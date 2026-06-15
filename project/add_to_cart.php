<?php
session_start();
include 'conn.php';

// Enhanced error handling and validation
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit();
}

// Validate input
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, 
    ['options' => ['min_range' => 1]]);

if (!$product_id || !$quantity) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit();
}

$user_id = $_SESSION['user']['user_id'];

try {
    $conn->begin_transaction();

    // Find or create a pending transaction
    $transaction_query = "SELECT transaction_id FROM transaction 
                          WHERE user_id = ? AND status = 'pending' 
                          LIMIT 1";
    $stmt_find_transaction = $conn->prepare($transaction_query);
    $stmt_find_transaction->bind_param("i", $user_id);
    $stmt_find_transaction->execute();
    $result = $stmt_find_transaction->get_result();

    if ($result->num_rows == 0) {
        // Create new transaction
        $insert_transaction = "INSERT INTO transaction (user_id, status, transaction_date) 
                               VALUES (?, 'pending', CURDATE())";
        $stmt_transaction = $conn->prepare($insert_transaction);
        $stmt_transaction->bind_param("i", $user_id);
        $stmt_transaction->execute();
        $transaction_id = $conn->insert_id;
    } else {
        $transaction_row = $result->fetch_assoc();
        $transaction_id = $transaction_row['transaction_id'];
    }

    // Fetch product details
    $product_query = "SELECT product_price, product_picture FROM product WHERE product_id = ?";
    $stmt_product = $conn->prepare($product_query);
    $stmt_product->bind_param("i", $product_id);
    $stmt_product->execute();
    $product_result = $stmt_product->get_result();
    
    if ($product_result->num_rows == 0) {
        throw new Exception("Product not found");
    }
    
    $product = $product_result->fetch_assoc();
    $product_price = $product['product_price'];
    $total_price = $product_price * $quantity;

    // Check if product exists in cart
    $check_cart = "SELECT cart_id FROM cart 
                   WHERE transaction_id = ? AND product_id = ?";
    $stmt_check = $conn->prepare($check_cart);
    $stmt_check->bind_param("ii", $transaction_id, $product_id);
    $stmt_check->execute();
    $existing_cart_item = $stmt_check->get_result()->fetch_assoc();

    if ($existing_cart_item) {
        // Update existing cart item
        $update_cart = "UPDATE cart SET total_product = total_product + ?, 
                        total_price = total_price + ? 
                        WHERE transaction_id = ? AND product_id = ?";
        $stmt_update = $conn->prepare($update_cart);
        $stmt_update->bind_param("iiii", $quantity, $total_price, $transaction_id, $product_id);
        $success = $stmt_update->execute();
    } else {
        // Insert new cart item
        $insert_cart = "INSERT INTO cart (total_product, total_price, transaction_id, product_id, product_picture, user_id) 
                        VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_cart = $conn->prepare($insert_cart);
        $stmt_cart->bind_param("iiissi", $quantity, $total_price, $transaction_id, $product_id, $product['product_picture'], $user_id);
        $success = $stmt_cart->execute();
    }

    $conn->commit();

    echo json_encode([
        'success' => true, 
        'message' => 'Product added to cart', 
        'transaction_id' => $transaction_id
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to add product: ' . $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>