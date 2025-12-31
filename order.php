<?php
session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    // Get cart data
    $cart = json_decode($_POST['cart'] ?? '[]', true);
    $total = 0;
    
    foreach ($cart as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $total += $itemTotal;
    }
    
    // Save to database
    $cart_json = $conn->real_escape_string(json_encode($cart));
    $name_escaped = $conn->real_escape_string($name);
    $address_escaped = $conn->real_escape_string($address);
    $phone_escaped = $conn->real_escape_string($phone);
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
    
    $sql = "INSERT INTO orders (user_id, items, total, name, address, phone) 
            VALUES ($user_id, '$cart_json', $total, '$name_escaped', '$address_escaped', '$phone_escaped')";
    
    if ($conn->query($sql) === TRUE) {
        // Clear cart
        echo "<script>localStorage.removeItem('cart');</script>";
        
        echo "<div style='text-align: center; padding: 2rem; background: white; border-radius: 8px;'>";
        echo "<h3>धन्यवाद, $name!</h3>";
        echo "<p>Your order has been placed successfully.</p>";
        echo "<p>Order ID: #" . $conn->insert_id . "</p>";
        echo "<p>We'll deliver to: $address</p>";
        echo "<p>We'll contact you at: $phone</p>";
        echo "<a href='index.html' class='btn'>Return Home</a>";
        echo "</div>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
    
    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order - MealMagic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo">MealMagic</h1>
            <nav>
                <a href="index.html">Home</a>
                <a href="menu.html">Menu</a>
                <a href="#" onclick="openLoginModal()">Login</a>
                <a href="#" onclick="openRegisterModal()">Register</a>
                <a href="cart.html">Cart (<span id="cartCount">0</span>)</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Place Your Order</h2>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process the order
            $name = $_POST['name'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];
            
            echo "<div style='text-align: center; padding: 2rem; background: white; border-radius: 8px;'>";
            echo "<h3>धन्यवाद, $name!</h3>";
            echo "<p>Your order has been placed successfully.</p>";
            echo "<p>We'll deliver to: $address</p>";
            echo "<p>We'll contact you at: $phone</p>";
            echo "<a href='index.html' class='btn'>Return Home</a>";
            echo "</div>";
            
            // Clear the cart
            echo "<script>localStorage.removeItem('cart');</script>";
            
        } else {
            // Show order form
            $cart = json_decode($_GET['cart'] ?? '[]', true);
            $total = 0;
            
            if (empty($cart)) {
                echo "<p>Your cart is empty</p>";
                echo "<a href='menu.html' class='btn'>Go to Menu</a>";
            } else {
                echo "<h3>Order Summary</h3>";
                foreach ($cart as $item) {
                    $itemTotal = $item['price'] * $item['quantity'];
                    $total += $itemTotal;
                    echo "<div class='cart-item'>";
                    echo "<div>{$item['name']} x {$item['quantity']}</div>";
                    echo "<div>रु " . number_format($itemTotal) . "</div>";
                    echo "</div>";
                }
                echo "<div class='cart-total'>Total: रु " . number_format($total) . "</div>";
                ?>
                
                <form method="POST" style="margin-top: 2rem; background: white; padding: 2rem; border-radius: 8px;">
    <input type="hidden" name="cart" id="cartData">
                        <label>Full Name:</label>
                        <input type="text" name="name" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label>Delivery Address:</label>
                        <textarea name="address" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label>Phone Number:</label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    <button type="submit" class="btn">Place Order</button>
                </form>
                <?php
            }
        }
        ?>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 MealMagic. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
// Populate cart data in hidden field
const cart = getCart();
document.getElementById('cartData').value = JSON.stringify(cart);
</script>

</body>
</html>