<?php
session_start();
include 'conn.php';

// Validate user session
if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$transaction_id = $_POST['transaction_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$post_code = $_POST['post-code'];
$total_amount = floatval($_POST['total-amount']);

try {
    // Start transaction
    $conn->begin_transaction();

    // Update transaction status
    $stmt = $conn->prepare("UPDATE transaction 
        SET status = 'paid', 
            total_amount = ?, 
            shipping_address = ?, 
            postal_code = ?
        WHERE user_id = ? AND status = 'pending'");
    $stmt->bind_param("dssi", $total_amount, $address, $post_code, $user_id);
    $stmt->execute();

    // Update cart items
    $update_cart = $conn->prepare("UPDATE cart c
        JOIN transaction t ON c.transaction_id = t.transaction_id
        SET c.status = 'paid'
        WHERE t.user_id = ? AND t.status = 'paid'");
    $update_cart->bind_param("i", $user_id);
    $update_cart->execute();

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success', 
        'transaction_id' => $transaction_id
    ]);
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'status' => 'error', 
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>