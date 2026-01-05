<?php
require_once 'includes/config.php';
session_start();

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itemId = intval($_POST['itemId']);
    $userId = $_SESSION['userId'];
    
    // Check if item exists and is available
    $checkQuery = "SELECT itemId FROM food_items WHERE itemId = ? AND isAvailable = TRUE";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Item not available']);
        exit();
    }
    $stmt->close();
    
    // Check if item already in cart
    $checkCartQuery = "SELECT cartId, quantity FROM cart WHERE userId = ? AND itemId = ?";
    $stmt = $conn->prepare($checkCartQuery);
    $stmt->bind_param("ii", $userId, $itemId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $cartItem = $result->fetch_assoc();
        $newQuantity = $cartItem['quantity'] + 1;
        
        $updateQuery = "UPDATE cart SET quantity = ? WHERE cartId = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ii", $newQuantity, $cartItem['cartId']);
        $updateStmt->execute();
        $updateStmt->close();
    } else {
        // Add new item to cart
        $insertQuery = "INSERT INTO cart (userId, itemId) VALUES (?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("ii", $userId, $itemId);
        $insertStmt->execute();
        $insertStmt->close();
    }
    $stmt->close();
    
    // Get updated cart count
    $countQuery = "SELECT COUNT(*) as count FROM cart WHERE userId = ?";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param("i", $userId);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $count = $countResult->fetch_assoc()['count'];
    $countStmt->close();
    
    echo json_encode(['success' => true, 'cartCount' => $count]);
}
?>