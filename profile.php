<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['userId'];
$userDetails = [];
$message = '';
$error = '';

// Get user details
$query = "SELECT * FROM users WHERE userId = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$userDetails = $result->fetch_assoc();
$stmt->close();

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullName = sanitizeInput($_POST['fullName']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    
    // Check if email is already taken by another user
    $checkQuery = "SELECT userId FROM users WHERE email = ? AND userId != ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("si", $email, $userId);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $error = 'Email already taken by another user';
    } else {
        $updateQuery = "UPDATE users SET fullName = ?, email = ?, phone = ?, address = ? WHERE userId = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ssssi", $fullName, $email, $phone, $address, $userId);
        
        if ($stmt->execute()) {
            // Update session
            $_SESSION['email'] = $email;
            $userDetails['fullName'] = $fullName;
            $userDetails['email'] = $email;
            $userDetails['phone'] = $phone;
            $userDetails['address'] = $address;
            
            $message = 'Profile updated successfully!';
        } else {
            $error = 'Failed to update profile';
        }
    }
    $stmt->close();
}

// Change password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];
    
    // Verify current password
    $checkQuery = "SELECT password FROM users WHERE userId = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();
    $stmt->close();
    
    if (!password_verify($currentPassword, $hashedPassword)) {
        $error = 'Current password is incorrect';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match';
    } elseif (strlen($newPassword) < 6) {
        $error = 'New password must be at least 6 characters';
    } else {
        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateQuery = "UPDATE users SET password = ? WHERE userId = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("si", $newHashedPassword, $userId);
        
        if ($stmt->execute()) {
            $message = 'Password changed successfully!';
        } else {
            $error = 'Failed to change password';
        }
        $stmt->close();
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="pageHeader">
    <h1 class="pageTitle">My Profile</h1>
    <p class="pageSubtitle">Manage your account information</p>
</div>

<div class="profileContainer">
    <?php if ($message): ?>
        <div class="alert alertSuccess">
            <?php echo $message; ?>
            <button class="closeAlert">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alertError">
            <?php echo $error; ?>
            <button class="closeAlert">&times;</button>
        </div>
    <?php endif; ?>
    
    <div class="profileSections">
        <!-- Profile Information -->
        <div class="profileSection">
            <h3 class="sectionTitle">
                <i class="fas fa-user-circle"></i> Personal Information
            </h3>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="formRow">
                    <div class="formGroup">
                        <label class="formLabel" for="username">Username</label>
                        <input type="text" class="formInput" id="username" 
                               value="<?php echo htmlspecialchars($userDetails['username']); ?>" disabled>
                    </div>
                    
                    <div class="formGroup">
                        <label class="formLabel" for="fullName">Full Name *</label>
                        <input type="text" class="formInput" id="fullName" name="fullName" 
                               value="<?php echo htmlspecialchars($userDetails['fullName']); ?>" required>
                    </div>
                </div>
                
                <div class="formRow">
                    <div class="formGroup">
                        <label class="formLabel" for="email">Email *</label>
                        <input type="email" class="formInput" id="email" name="email" 
                               value="<?php echo htmlspecialchars($userDetails['email']); ?>" required>
                    </div>
                    
                    <div class="formGroup">
                        <label class="formLabel" for="phone">Phone Number</label>
                        <input type="tel" class="formInput" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($userDetails['phone'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="formGroup">
                    <label class="formLabel" for="address">Address</label>
                    <textarea class="formInput" id="address" name="address" rows="3"><?php echo htmlspecialchars($userDetails['address'] ?? ''); ?></textarea>
                </div>
                
                <div class="formGroup">
                    <p class="memberSince">
                        <i class="far fa-calendar"></i> 
                        Member since: <?php echo date('F d, Y', strtotime($userDetails['createdAt'])); ?>
                    </p>
                </div>
                
                <button type="submit" name="update_profile" class="submitButton">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </form>
        </div>
        
        <!-- Change Password -->
        <div class="profileSection">
            <h3 class="sectionTitle">
                <i class="fas fa-lock"></i> Change Password
            </h3>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="formGroup">
                    <label class="formLabel" for="currentPassword">Current Password *</label>
                    <input type="password" class="formInput" id="currentPassword" name="currentPassword" required>
                </div>
                
                <div class="formGroup">
                    <label class="formLabel" for="newPassword">New Password *</label>
                    <input type="password" class="formInput" id="newPassword" name="newPassword" required>
                </div>
                
                <div class="formGroup">
                    <label class="formLabel" for="confirmPassword">Confirm New Password *</label>
                    <input type="password" class="formInput" id="confirmPassword" name="confirmPassword" required>
                </div>
                
                <button type="submit" name="change_password" class="submitButton">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </form>
        </div>
        
        <!-- Order Stats -->
        <div class="profileSection">
            <h3 class="sectionTitle">
                <i class="fas fa-chart-bar"></i> Order Statistics
            </h3>
            
            <?php
            $statsQuery = "SELECT 
                COUNT(*) as totalOrders,
                COALESCE(SUM(totalAmount), 0) as totalSpent,
                COALESCE(AVG(totalAmount), 0) as avgOrderValue
                FROM orders 
                WHERE userId = ?";
            $stmt = $conn->prepare($statsQuery);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $statsResult = $stmt->get_result();
            $stats = $statsResult->fetch_assoc();
            $stmt->close();
            ?>
            
            <div class="statsGrid">
                <div class="statCard">
                    <div class="statIcon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="statInfo">
                        <h4 class="statValue"><?php echo $stats['totalOrders'] ?? 0; ?></h4>
                        <p class="statLabel">Total Orders</p>
                    </div>
                </div>
                
                <div class="statCard">
                    <div class="statIcon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="statInfo">
                        <h4 class="statValue">$<?php echo number_format($stats['totalSpent'] ?? 0, 2); ?></h4>
                        <p class="statLabel">Total Spent</p>
                    </div>
                </div>
                
                <div class="statCard">
                    <div class="statIcon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="statInfo">
                        <h4 class="statValue">$<?php echo number_format($stats['avgOrderValue'] ?? 0, 2); ?></h4>
                        <p class="statLabel">Avg. Order</p>
                    </div>
                </div>
            </div>
            
            <div class="profileActions">
                <a href="orders.php" class="profileActionBtn">
                    <i class="fas fa-history"></i> View Order History
                </a>
                <a href="logout.php" class="profileActionBtn logoutBtn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>