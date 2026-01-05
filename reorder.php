<?php
require_once 'includes/config.php';
session_start();

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $orderId = intval($_POST['orderId']);
    $userId = $_SESSION['userId'];
    
    // Verify order belongs to user
    $verifyQuery = "SELECT orderId FROM orders WHERE orderId = ? AND userId = ?";
    $stmt = $conn->prepare($verifyQuery);
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit();
    }
    $stmt->close();
    
    // Get order items
    $itemsQuery = "SELECT oi.itemId, oi.quantity, f.price, f.isAvailable 
                   FROM order_items oi 
                   JOIN food_items f ON oi.itemId = f.itemId 
                   WHERE oi.orderId = ?";
    $stmt = $conn->prepare($itemsQuery);
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $addedItems = 0;
    while ($item = $result->fetch_assoc()) {
        if ($item['isAvailable']) {
            // Check if item already in cart
            $checkCartQuery = "SELECT cartId, quantity FROM cart WHERE userId = ? AND itemId = ?";
            $checkStmt = $conn->prepare($checkCartQuery);
            $checkStmt->bind_param("ii", $userId, $item['itemId']);
            $checkStmt->execute();
            $cartResult = $checkStmt->get_result();
            
            if ($cartResult->num_rows > 0) {
                // Update quantity
                $cartItem = $cartResult->fetch_assoc();
                $newQuantity = $cartItem['quantity'] + $item['quantity'];
                
                $updateQuery = "UPDATE cart SET quantity = ? WHERE cartId = ?";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bind_param("ii", $newQuantity, $cartItem['cartId']);
                $updateStmt->execute();
                $updateStmt->close();
            } else {
                // Add new item to cart
                $insertQuery = "INSERT INTO cart (userId, itemId, quantity) VALUES (?, ?, ?)";
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->bind_param("iii", $userId, $item['itemId'], $item['quantity']);
                $insertStmt->execute();
                $insertStmt->close();
            }
            $checkStmt->close();
            $addedItems++;
        }
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => "{$addedItems} items added to cart"]);
}
?>