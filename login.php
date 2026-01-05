<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$email = $password = '';
$emailErr = $passwordErr = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate email
    if (empty($_POST['email'])) {
        $emailErr = 'Email is required';
    } else {
        $email = sanitizeInput($_POST['email']);
    }
    
    // Validate password
    if (empty($_POST['password'])) {
        $passwordErr = 'Password is required';
    } else {
        $password = $_POST['password'];
    }
    
    // If no errors, attempt login
    if (empty($emailErr) && empty($passwordErr)) {
        $query = "SELECT userId, username, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['userId'] = $user['userId'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                
                header('Location: index.php');
                exit();
            } else {
                $passwordErr = 'Invalid password';
            }
        } else {
            $emailErr = 'No account found with this email';
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="authContainer">
    <h2 class="formTitle">Login to Your Account</h2>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alertSuccess">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
            <button class="closeAlert">&times;</button>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="formGroup">
            <label class="formLabel" for="email">Email *</label>
            <input type="email" class="formInput" id="email" name="email" 
                   value="<?php echo htmlspecialchars($email); ?>" required>
            <?php if (!empty($emailErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $emailErr; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="formGroup">
            <label class="formLabel" for="password">Password *</label>
            <input type="password" class="formInput" id="password" name="password" required>
            <?php if (!empty($passwordErr)): ?>
                <span style="color: var(--dangerColor); font-size: 0.9rem;"><?php echo $passwordErr; ?></span>
            <?php endif; ?>
        </div>
        
        <button type="submit" class="submitButton">Login</button>
        
        <div class="formFooter">
            Don't have an account? <a href="register.php" class="formLink">Register here</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>