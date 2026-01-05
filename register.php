<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$username = $email = $fullName = $phone = $address = $password = $confirmPassword = '';
$usernameErr = $emailErr = $passwordErr = $confirmPasswordErr = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate username
    if (empty($_POST['username'])) {
        $usernameErr = 'Username is required';
    } else {
        $username = sanitizeInput($_POST['username']);
        $checkQuery = "SELECT userId FROM users WHERE username = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $usernameErr = 'Username already taken';
        }
        $stmt->close();
    }
    
    // Validate email
    if (empty($_POST['email'])) {
        $emailErr = 'Email is required';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $emailErr = 'Invalid email format';
    } else {
        $email = sanitizeInput($_POST['email']);
        $checkQuery = "SELECT userId FROM users WHERE email = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $emailErr = 'Email already registered';
        }
        $stmt->close();
    }
    
    // Validate password
    if (empty($_POST['password'])) {
        $passwordErr = 'Password is required';
    } elseif (strlen($_POST['password']) < 6) {
        $passwordErr = 'Password must be at least 6 characters';
    } else {
        $password = $_POST['password'];
    }
    
    // Validate confirm password
    if (empty($_POST['confirmPassword'])) {
        $confirmPasswordErr = 'Please confirm password';
    } else {
        $confirmPassword = $_POST['confirmPassword'];
        if ($password !== $confirmPassword) {
            $confirmPasswordErr = 'Passwords do not match';
        }
    }
    
    // Other fields
    $fullName = sanitizeInput($_POST['fullName']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    
    // If no errors, register user
    if (empty($usernameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmPasswordErr)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $insertQuery = "INSERT INTO users (username, email, password, fullName, phone, address) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssssss", $username, $email, $hashedPassword, $fullName, $phone, $address);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: login.php');
            exit();
        } else {
            $error = 'Registration failed. Please try again.';
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="authContainer">
    <h2 class="formTitle">Create Account</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alertError">
            <?php echo $error; ?>
            <button class="closeAlert">&times;</button>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="formGroup">
            <label class="formLabel" for="username">Username *</label>
            <input type="text" class="formInput" id="username" name="username" 
                   value="<?php echo htmlspecialchars($username); ?>" required>
            <?php if (!empty($usernameErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $usernameErr; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="email">Email *</label>
            <input type="email" class="formInput" id="email" name="email" 
                   value="<?php echo htmlspecialchars($email); ?>" required>
            <?php if (!empty($emailErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $emailErr; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="fullName">Full Name</label>
            <input type="text" class="formInput" id="fullName" name="fullName" 
                   value="<?php echo htmlspecialchars($fullName); ?>">
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="phone">Phone Number</label>
            <input type="tel" class="formInput" id="phone" name="phone" 
                   value="<?php echo htmlspecialchars($phone); ?>">
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="address">Address</label>
            <textarea class="formInput" id="address" name="address" rows="3"><?php echo htmlspecialchars($address); ?></textarea>
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="password">Password *</label>
            <input type="password" class="formInput" id="password" name="password" required>
            <?php if (!empty($passwordErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $passwordErr; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="confirmPassword">Confirm Password *</label>
            <input type="password" class="formInput" id="confirmPassword" name="confirmPassword" required>
            <?php if (!empty($confirmPasswordErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $confirmPasswordErr; ?></span>
            <?php endif; ?>
        </div>
        
        <button type="submit" class="submitButton">Register</button>
        
        <div class="formFooter">
            Already have an account? <a href="login.php" class="formLink">Login here</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>