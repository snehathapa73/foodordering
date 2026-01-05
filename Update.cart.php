<?php
require_once 'includes/config.php';
session_start();

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itemId = intval($_POST['itemId']);
    $action = $_POST['action'];
    $userId = $_SESSION['userId'];
    
    // Get current quantity
    $getQuery = "SELECT cartId, quantity FROM cart WHERE userId = ? AND itemId = ?";
    $stmt = $conn->prepare($getQuery);
    $stmt->bind_param("ii", $userId, $itemId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Item not in cart']);
        exit();
    }
    
    $cartItem = $result->fetch_assoc();
    $newQuantity = $cartItem['quantity'];
    
    if ($action == 'increase') {
        $newQuantity++;
    } elseif ($action == 'decrease') {
        $newQuantity--;
        if ($newQuantity < 1) {
            // Remove item if quantity becomes 0
            $deleteQuery = "DELETE FROM cart WHERE cartId = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->bind_param("i", $cartItem['cartId']);
            $deleteStmt->execute();
            $deleteStmt->close();
            
            echo json_encode(['success' => true, 'removed' => true]);
            exit();
        }
    }
    
    // Update quantity
    $updateQuery = "UPDATE cart SET quantity = ? WHERE cartId = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ii", $newQuantity, $cartItem['cartId']);
    $updateStmt->execute();
    $updateStmt->close();
    
    echo json_encode(['success' => true]);
}
?>