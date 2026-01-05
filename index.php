<?php
require_once 'includes/config.php';
?>

<?php include 'includes/header.php'; ?>

<div class="heroSection">
    <h1 class="heroTitle">Delicious Food Delivered to Your Door</h1>
    <p class="heroSubtitle">Order from the best restaurants in town. Fast delivery, great prices!</p>
    <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="ctaButton">Get Started</a>
    <?php else: ?>
        <a href="menu.php" class="ctaButton">Order Now</a>
    <?php endif; ?>
</div>

<h2 class="sectionTitle">Popular Items</h2>
<div class="foodGrid">
    <?php
    $query = "SELECT * FROM food_items WHERE isAvailable = TRUE LIMIT 6";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) > 0):
        while ($item = mysqli_fetch_assoc($result)):
    ?>
    <div class="foodCard">
        <div class="foodImagePlaceholder">
            <?php if(isset($item['itemImage']) && $item['itemImage']): ?>
                <img src="images/food/<?php echo $item['itemImage']; ?>" 
                     alt="<?php echo $item['itemName']; ?>" class="foodImage">
            <?php else: ?>
                <div class="foodImageDefault">
                    <i class="fas fa-utensils"></i>
                </div>
            <?php endif; ?>
        </div>
        <div class="foodInfo">
            <h3 class="foodTitle"><?php echo $item['itemName']; ?></h3>
            <p class="foodDescription"><?php echo $item['description']; ?></p>
            <div class="foodPriceRow">
                <p class="foodPrice">$<?php echo number_format($item['price'], 2); ?></p>
                <?php if (isLoggedIn()): ?>
                    <button class="addToCartBtn" data-item-id="<?php echo $item['itemId']; ?>">
                        <i class="fas fa-cart-plus"></i> Add
                    </button>
                <?php else: ?>
                    <button class="addToCartBtn" onclick="window.location.href='login.php'">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; 
    else: ?>
    <div class="emptyState">
        <i class="fas fa-utensils fa-3x"></i>
        <h3>No items available</h3>
        <p>Check back later for our delicious menu!</p>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>