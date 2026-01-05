<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['userId'];
$orders = [];

$query = "SELECT o.*, COUNT(oi.orderItemId) as itemCount 
          FROM orders o 
          LEFT JOIN order_items oi ON o.orderId = oi.orderId 
          WHERE o.userId = ? 
          GROUP BY o.orderId 
          ORDER BY o.orderDate DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($order = $result->fetch_assoc()) {
    // Get order items
    $itemQuery = "SELECT oi.*, f.itemName 
                  FROM order_items oi 
                  JOIN food_items f ON oi.itemId = f.itemId 
                  WHERE oi.orderId = ?";
    $itemStmt = $conn->prepare($itemQuery);
    $itemStmt->bind_param("i", $order['orderId']);
    $itemStmt->execute();
    $itemResult = $itemStmt->get_result();
    $order['items'] = [];
    while ($item = $itemResult->fetch_assoc()) {
        $order['items'][] = $item;
    }
    $itemStmt->close();
    
    $orders[] = $order;
}
$stmt->close();
?>
<?php include 'includes/header.php'; ?>

<div class="pageHeader">
    <h1 class="pageTitle">My Orders</h1>
    <p class="pageSubtitle">Track your order history</p>
</div>

<?php if (empty($orders)): ?>
    <div class="emptyState">
        <i class="fas fa-receipt fa-3x"></i>
        <h3>No orders yet</h3>
        <p>Your order history will appear here</p>
        <a href="menu.php" class="ctaButton">Order Now</a>
    </div>
<?php else: ?>
    <div class="ordersContainer">
        <?php foreach ($orders as $order): ?>
            <div class="orderCard">
                <div class="orderHeader">
                    <div class="orderInfo">
                        <h4 class="orderId">Order #<?php echo str_pad($order['orderId'], 6, '0', STR_PAD_LEFT); ?></h4>
                        <p class="orderDate">
                            <i class="far fa-calendar"></i>
                            <?php echo date('F d, Y - h:i A', strtotime($order['orderDate'])); ?>
                        </p>
                    </div>
                    
                    <div class="orderStatus">
                        <span class="statusBadge status<?php echo ucfirst(str_replace(' ', '', $order['status'])); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                        <p class="orderTotal">$<?php echo number_format($order['totalAmount'], 2); ?></p>
                    </div>
                </div>
                
                <div class="orderItems">
                    <?php foreach ($order['items'] as $item): ?>
                        <div class="orderItem">
                            <span class="itemName"><?php echo htmlspecialchars($item['itemName']); ?> x<?php echo $item['quantity']; ?></span>
                            <span class="itemPrice">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="orderFooter">
                    <div class="deliveryInfo">
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($order['deliveryAddress']); ?></p>
                        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['phone']); ?></p>
                    </div>
                    
                    <div class="orderActions">
                        <button class="reorderBtn" data-order-id="<?php echo $order['orderId']; ?>">
                            Reorder
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reorder functionality
    const reorderBtns = document.querySelectorAll('.reorderBtn');
    reorderBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const orderId = this.getAttribute('data-order-id');
            reorderItems(orderId);
        });
    });
});

function reorderItems(orderId) {
    fetch('reorder.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `orderId=${orderId}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showAlert('Items added to cart!', 'success');
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 1500);
        } else {
            showAlert(data.message, 'error');
        }
    });
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert${type.charAt(0).toUpperCase() + type.slice(1)}`;
    alertDiv.innerHTML = `
        ${message}
        <button class="closeAlert">&times;</button>
    `;
    
    document.querySelector('.mainContent').prepend(alertDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>

<?php include 'includes/footer.php'; ?>