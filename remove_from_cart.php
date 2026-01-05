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
    $userId = $_SESSION['userId'];
    
    $deleteQuery = "DELETE FROM cart WHERE userId = ? AND itemId = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("ii", $userId, $itemId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
    }
    $stmt->close();
}
?>