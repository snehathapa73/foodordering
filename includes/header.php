<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="siteHeader">
        <nav class="mainNav">
            <div class="navContainer">
                <a href="index.php" class="logo">
                    <i class="fas fa-utensils"></i>
                    <span class="logoText">FoodHub</span>
                </a>
                
                <div class="navMenu" id="navMenu">
                    <a href="index.php" class="navLink">Home</a>
                    <a href="menu.php" class="navLink">Menu</a>
                    <?php if(isset($_SESSION['userId'])): ?>
                        <a href="cart.php" class="navLink">Cart 
                            <span class="cartCount" id="cartCount">
                                <?php
                                if(isset($_SESSION['userId'])) {
                                    require_once 'includes/config.php';
                                    $userId = $_SESSION['userId'];
                                    $cartQuery = "SELECT COUNT(*) as count FROM cart WHERE userId = ?";
                                    $stmt = $conn->prepare($cartQuery);
                                    $stmt->bind_param("i", $userId);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['count'];
                                } else {
                                    echo "0";
                                }
                                ?>
                            </span>
                        </a>
                        <a href="orders.php" class="navLink">Orders</a>
                        <a href="profile.php" class="navLink">Profile</a>
                        <a href="logout.php" class="navLink logoutBtn">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="navLink">Login</a>
                        <a href="register.php" class="navLink registerBtn">Register</a>
                    <?php endif; ?>
                </div>
                
                <button class="hamburgerMenu" id="hamburgerMenu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>
    </header>
    <main class="mainContent">