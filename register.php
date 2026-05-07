<?php
$pageTitle = "Register";
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitizeInput($_POST['first_name'] ?? '');
    $lastName = sanitizeInput($_POST['last_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $userType = sanitizeInput($_POST['user_type'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($firstName) || empty($lastName) || empty($email) || empty($userType) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif (getUserByEmail($email)) {
        $error = 'Email already registered';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, user_type, password, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $firstName, $lastName, $email, $phone, $userType, $hashedPassword);
        
        if ($stmt->execute()) {
            $userId = $conn->insert_id;
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $firstName . ' ' . $lastName;
            $_SESSION['user_type'] = $userType;
            
            logActivity($userId, 'registration', 'New user registered');
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Registration failed. Please try again.';
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<?php include 'includes/header.php'; ?>

<div style="max-width:500px; margin:40px auto; font-family:'Inter', sans-serif;">
    
    <div style="background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 12px rgba(0,0,0,0.1);">
        
        <div style="text-align:center; margin-bottom:20px;">
            <h2 style="margin-bottom:5px;">Create an Account</h2>
            <p style="color:#666;">Join our community of migrant workers and advocates</p>
        </div>
        
        <?php if ($error): ?>
            <div style="background:#ffe5e5; color:#d8000c; padding:10px; border-radius:5px; margin-bottom:15px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            
            <div style="display:flex; gap:10px;">
                <div style="flex:1;">
                    <label>First Name *</label>
                    <input type="text" name="first_name" required 
                           style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
                </div>
                <div style="flex:1;">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" required 
                           style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
                </div>
            </div>

            <div style="margin-top:15px;">
                <label>Email *</label>
                <input type="email" name="email" required 
                       style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
            </div>

            <div style="margin-top:15px;">
                <label>Phone</label>
                <input type="tel" name="phone" 
                       style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
            </div>

            <div style="margin-top:15px;">
                <label>I am a *</label>
                <select name="user_type" required 
                        style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
                    <option value="">Select one</option>
                    <option value="worker">Migrant Worker</option>
                    <option value="advocate">Advocate / Supporter</option>
                    <option value="employer">Ethical Employer</option>
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-top:15px;">
                <div style="flex:1;">
                    <label>Password *</label>
                    <input type="password" name="password" required 
                           style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
                </div>
                <div style="flex:1;">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" required 
                           style="width:100%; padding:10px; margin-top:5px; border:1px solid #ddd; border-radius:5px;">
                </div>
            </div>

            <button type="submit" 
                    style="width:100%; margin-top:20px; padding:12px; background:#4a90e2; color:#fff; border:none; border-radius:5px; font-size:16px; cursor:pointer;">
                Create Account →
            </button>
        </form>

        <div style="text-align:center; margin:15px 0;">
            <span style="color:#999;">or</span>
        </div>

        <p style="text-align:center;">
            Already have an account? 
            <a href="login.php" style="color:#4a90e2; text-decoration:none;">Sign in</a>
        </p>

    </div>
</div>

<?php include 'includes/footer.php'; ?>