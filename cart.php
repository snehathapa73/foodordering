<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['userId'];
$cartItems = [];
$total = 0;

// Get cart items
$query = "SELECT c.*, f.itemName, f.price, f.itemImage 
          FROM cart c 
          JOIN food_items f ON c.itemId = f.itemId 
          WHERE c.userId = ? AND f.isAvailable = TRUE";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($item = $result->fetch_assoc()) {
    $itemTotal = $item['price'] * $item['quantity'];
    $total += $itemTotal;
    $cartItems[] = $item;
}
$stmt->close();
?>
<?php include 'includes/header.php'; ?>

<div class="pageHeader">
    <h1 class="pageTitle">Your Shopping Cart</h1>
    <p class="pageSubtitle">Review and manage your order</p>
</div>

<?php if (empty($cartItems)): ?>
    <div class="emptyCart">
        <i class="fas fa-shopping-cart fa-3x"></i>
        <h3>Your cart is empty</h3>
        <p>Add some delicious items from our menu!</p>
        <a href="menu.php" class="ctaButton">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="cartContainer">
        <div class="cartItems">
            <?php foreach ($cartItems as $item): ?>
                <div class="cartItem" id="cartItem-<?php echo $item['itemId']; ?>">
                    <div class="cartItemImage">
                        <?php if(isset($item['itemImage']) && $item['itemImage']): ?>
                            <img src="images/food/<?php echo $item['itemImage']; ?>" alt="<?php echo $item['itemName']; ?>">
                        <?php else: ?>
                            <div class="imagePlaceholder">
                                <i class="fas fa-utensils"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="cartItemInfo">
                        <h4 class="cartItemName"><?php echo $item['itemName']; ?></h4>
                        <p class="cartItemPrice">$<?php echo number_format($item['price'], 2); ?></p>
                    </div>
                    
                    <div class="cartItemActions">
                        <div class="quantityControl">
                            <button class="quantityBtn" data-action="decrease" data-item-id="<?php echo $item['itemId']; ?>">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantityDisplay"><?php echo $item['quantity']; ?></span>
                            <button class="quantityBtn" data-action="increase" data-item-id="<?php echo $item['itemId']; ?>">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <p class="itemTotal">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        
                        <button class="removeItemBtn" data-item-id="<?php echo $item['itemId']; ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cartSummary">
            <h3 class="summaryTitle">Order Summary</h3>
            
            <div class="summaryRow">
                <span>Subtotal</span>
                <span>$<?php echo number_format($total, 2); ?></span>
            </div>
            
            <div class="summaryRow">
                <span>Delivery Fee</span>
                <span>$2.99</span>
            </div>
            
            <div class="summaryRow">
                <span>Tax (10%)</span>
                <span>$<?php echo number_format($total * 0.1, 2); ?></span>
            </div>
            
            <div class="totalRow">
                <span>Total</span>
                <span>$<?php echo number_format($total + 2.99 + ($total * 0.1), 2); ?></span>
            </div>
            
            <a href="checkout.php" class="checkoutBtn">
                <i class="fas fa-shopping-bag"></i> Proceed to Checkout
            </a>
            
            <a href="menu.php" class="continueShoppingBtn">
                <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>