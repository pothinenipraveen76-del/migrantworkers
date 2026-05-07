<?php
$pageTitle = "Login";
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $user = getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_type'] = $user['user_type'];
            
            logActivity($user['id'], 'login', 'User logged in successfully');
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div style="display:flex; justify-content:center; align-items:center; min-height:80vh; padding:20px; font-family:'Inter', sans-serif;">

    <div style="background:#fff; padding:35px; border-radius:10px; box-shadow:0 5px 20px rgba(0,0,0,0.1); width:100%; max-width:400px;">

        <!-- Header -->
        <div style="text-align:center; margin-bottom:25px;">
            <h2 style="margin-bottom:5px;">Welcome Back</h2>
            <p style="color:#666;">Login to your account</p>
        </div>
        
        <!-- Error -->
        <?php if ($error): ?>
            <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Form -->
        <form method="POST" action="">
            
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px;">Email Address</label>
                <input type="email" name="email" required placeholder="your@email.com"
                       style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px;">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
            </div>

            <button type="submit"
                    style="width:100%; padding:10px; background:#4a90e2; color:#fff; border:none; border-radius:5px; cursor:pointer; transition:0.3s;"
                    onmouseover="this.style.background='#357abd'"
                    onmouseout="this.style.background='#4a90e2'">
                Sign In
            </button>
        </form>
        
        <!-- Divider -->
        <div style="text-align:center; margin:20px 0; color:#999;">
            ─── or ───
        </div>
        
        <!-- Footer -->
        <p style="text-align:center;">
            Don't have an account?
            <a href="register.php" style="color:#4a90e2; text-decoration:none;">Sign up now</a>
        </p>

    </div>
</div>

<?php include 'includes/footer.php'; ?>