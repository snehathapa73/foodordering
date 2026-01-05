<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['userId'];
$userDetails = [];
$cartItems = [];
$total = 0;

// Get user details
$userQuery = "SELECT fullName, email, phone, address FROM users WHERE userId = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$userDetails = $userResult->fetch_assoc();
$stmt->close();

// Get cart items
$cartQuery = "SELECT c.*, f.itemName, f.price 
              FROM cart c 
              JOIN food_items f ON c.itemId = f.itemId 
              WHERE c.userId = ? AND f.isAvailable = TRUE";
$stmt = $conn->prepare($cartQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($item = $result->fetch_assoc()) {
    $itemTotal = $item['price'] * $item['quantity'];
    $total += $itemTotal;
    $cartItems[] = $item;
}
$stmt->close();

// Calculate final total
$deliveryFee = 2.99;
$tax = $total * 0.1;
$finalTotal = $total + $deliveryFee + $tax;

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deliveryAddress = sanitizeInput($_POST['deliveryAddress']);
    $phone = sanitizeInput($_POST['phone']);
    $paymentMethod = sanitizeInput($_POST['paymentMethod']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insert order
        $orderQuery = "INSERT INTO orders (userId, totalAmount, deliveryAddress, phone, paymentMethod) 
                       VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($orderQuery);
        $stmt->bind_param("idsss", $userId, $finalTotal, $deliveryAddress, $phone, $paymentMethod);
        $stmt->execute();
        $orderId = $stmt->insert_id;
        $stmt->close();
        
        // Insert order items
        $orderItemQuery = "INSERT INTO order_items (orderId, itemId, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($orderItemQuery);
        
        foreach ($cartItems as $item) {
            $stmt->bind_param("iiid", $orderId, $item['itemId'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        $stmt->close();
        
        // Clear cart
        $clearCartQuery = "DELETE FROM cart WHERE userId = ?";
        $stmt = $conn->prepare($clearCartQuery);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
        
        // Commit transaction
        mysqli_commit($conn);
        
        $_SESSION['order_success'] = true;
        $_SESSION['order_id'] = $orderId;
        header('Location: order_success.php');
        exit();
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Order failed. Please try again.";
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="pageHeader">
    <h1 class="pageTitle">Checkout</h1>
    <p class="pageSubtitle">Complete your order</p>
</div>

<?php if (empty($cartItems)): ?>
    <div class="emptyState">
        <i class="fas fa-shopping-cart fa-3x"></i>
        <h3>Your cart is empty</h3>
        <a href="menu.php" class="ctaButton">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="checkoutContainer">
        <?php if (isset($error)): ?>
            <div class="alert alertError">
                <?php echo $error; ?>
                <button class="closeAlert">&times;</button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="checkoutForm">
            <div class="checkoutSection">
                <h3 class="sectionTitle">Delivery Information</h3>
                
                <div class="formGroup">
                    <label class="formLabel" for="fullName">Full Name</label>
                    <input type="text" class="formInput" id="fullName" name="fullName" 
                           value="<?php echo htmlspecialchars($userDetails['fullName'] ?? ''); ?>" required>
                </div>
                
                <div class="formGroup">
                    <label class="formLabel" for="phone">Phone Number</label>
                    <input type="tel" class="formInput" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($userDetails['phone'] ?? ''); ?>" required>
                </div>
                
                <div class="formGroup">
                    <label class="formLabel" for="deliveryAddress">Delivery Address</label>
                    <textarea class="formInput" id="deliveryAddress" name="deliveryAddress" 
                              rows="3" required><?php echo htmlspecialchars($userDetails['address'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <div class="checkoutSection">
                <h3 class="sectionTitle">Payment Method</h3>
                
                <div class="paymentMethods">
                    <label class="paymentMethod">
                        <input type="radio" name="paymentMethod" value="cash" checked>
                        <span class="paymentLabel">
                            <i class="fas fa-money-bill-wave"></i>
                            Cash on Delivery
                        </span>
                    </label>
                    
                    <label class="paymentMethod">
                        <input type="radio" name="paymentMethod" value="card">
                        <span class="paymentLabel">
                            <i class="fas fa-credit-card"></i>
                            Credit/Debit Card
                        </span>
                    </label>
                </div>
            </div>
            
            <div class="checkoutSection">
                <h3 class="sectionTitle">Order Summary</h3>
                
                <div class="orderSummary">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="orderItem">
                            <span class="itemName"><?php echo htmlspecialchars($item['itemName']); ?> x<?php echo $item['quantity']; ?></span>
                            <span class="itemPrice">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="summaryDivider"></div>
                    
                    <div class="summaryRow">
                        <span>Subtotal</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    
                    <div class="summaryRow">
                        <span>Delivery Fee</span>
                        <span>$<?php echo number_format($deliveryFee, 2); ?></span>
                    </div>
                    
                    <div class="summaryRow">
                        <span>Tax (10%)</span>
                        <span>$<?php echo number_format($tax, 2); ?></span>
                    </div>
                    
                    <div class="totalRow">
                        <span>Total Amount</span>
                        <span>$<?php echo number_format($finalTotal, 2); ?></span>
                    </div>
                </div>
                
                <button type="submit" class="submitOrderBtn">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>