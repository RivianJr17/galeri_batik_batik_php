<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$post_code = $_POST['post_code'];
$total = floatval($_POST['total']);
$subtotal = floatval($_POST['subtotal']);

// Generate unique transaction ID
$transaction_id = 'TRX-' . $user_id . '-' . time() . '-' . bin2hex(random_bytes(4));

try {
    $conn->begin_transaction();

    // Insert transaction
    $stmt = $conn->prepare("INSERT INTO transaction (transaction_id, user_id, total_amount, shipping_address, postal_code, status) VALUES (?, ?, ?, ?, ?, 'paid')");
    $stmt->bind_param("sisss", $transaction_id, $user_id, $total, $address, $post_code);
    $stmt->execute();
    $user_id = $_SESSION['user']['user_id'];

    $total = hitungTotal(); // Fungsi untuk menghitung total


    // Update cart items with new transaction ID and mark as paid
    $update_stmt = $conn->prepare("UPDATE cart SET transaction_id = ?, status = 'paid' WHERE transaction_id IN (SELECT transaction_id FROM transaction WHERE user_id = ? AND status = 'pending')");
    $update_stmt->bind_param("si", $transaction_id, $user_id);
    $update_stmt->execute();

    $conn->commit();

    echo json_encode([
        'status' => 'success', 
        'transaction_id' => $transaction_id
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error', 
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}
$conn->close();
?>