<?php
require_once 'includes/config.php';

if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
    header('Location: index.php');
    exit();
}

$orderId = $_SESSION['order_id'];
unset($_SESSION['order_success']);
unset($_SESSION['order_id']);
?>
<?php include 'includes/header.php'; ?>

<div class="orderSuccessContainer">
    <div class="successCard">
        <div class="successIcon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="successTitle">Order Placed Successfully!</h1>
        
        <div class="orderDetails">
            <p class="orderIdDisplay">
                <strong>Order ID:</strong> #<?php echo str_pad($orderId, 6, '0', STR_PAD_LEFT); ?>
            </p>
            <p class="orderMessage">
                Thank you for your order! We've received it and will start preparing your food soon.
            </p>
        </div>
        
        <div class="estimatedDelivery">
            <h3><i class="fas fa-clock"></i> Estimated Delivery</h3>
            <p class="deliveryTime">30-45 minutes</p>
        </div>
        
        <div class="successActions">
            <a href="orders.php" class="successBtn viewOrdersBtn">
                <i class="fas fa-history"></i> View Orders
            </a>
            <a href="menu.php" class="successBtn orderAgainBtn">
                <i class="fas fa-utensils"></i> Order Again
            </a>
            <a href="index.php" class="successBtn homeBtn">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>