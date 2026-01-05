<?php
require_once 'includes/config.php';
?>
<?php include 'includes/header.php'; ?>

<div class="pageHeader">
    <h1 class="pageTitle">Our Menu</h1>
    <p class="pageSubtitle">Choose from our delicious selection</p>
</div>

<div class="categoryFilter">
    <button class="filterBtn active" data-category="all">All Items</button>
    <?php
    $catQuery = "SELECT * FROM categories";
    $catResult = mysqli_query($conn, $catQuery);
    if($catResult && mysqli_num_rows($catResult) > 0):
        while($category = mysqli_fetch_assoc($catResult)): ?>
            <button class="filterBtn" data-category="<?php echo $category['categoryId']; ?>">
                <?php echo $category['categoryName']; ?>
            </button>
        <?php endwhile;
    endif; ?>
</div>

<div class="foodGrid" id="menuItems">
    <?php
    $query = "SELECT f.*, c.categoryName FROM food_items f 
              LEFT JOIN categories c ON f.categoryId = c.categoryId 
              WHERE f.isAvailable = TRUE";
    $result = mysqli_query($conn, $query);
    
    if($result && mysqli_num_rows($result) > 0):
        while ($item = mysqli_fetch_assoc($result)):
    ?>
    <div class="foodCard" data-category="<?php echo $item['categoryId'] ?? '0'; ?>">
        <div class="foodImagePlaceholder">
            <?php if(isset($item['itemImage']) && $item['itemImage']): ?>
                <img src="images/food/<?php echo $item['itemImage']; ?>" alt="<?php echo $item['itemName']; ?>" class="foodImage">
            <?php else: ?>
                <div class="foodImageDefault">
                    <i class="fas fa-utensils"></i>
                </div>
            <?php endif; ?>
        </div>
        <div class="foodInfo">
            <span class="foodCategory"><?php echo $item['categoryName'] ?? 'Uncategorized'; ?></span>
            <h3 class="foodTitle"><?php echo $item['itemName']; ?></h3>
            <p class="foodDescription"><?php echo $item['description']; ?></p>
            <div class="foodPriceRow">
                <span class="foodPrice">$<?php echo number_format($item['price'], 2); ?></span>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filterBtn');
    const menuItems = document.querySelectorAll('.foodCard');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.getAttribute('data-category');
            
            // Filter items
            menuItems.forEach(item => {
                if(category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>