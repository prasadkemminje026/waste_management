<?php
session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: ../$role/index.php");
    exit();
}

$error = '';
$success = '';

// Handle Login Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Check if user exists
        $query = "SELECT * FROM users WHERE email = '$email' AND password = MD5('$password')";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            // Check if account is active
            if ($user['status'] == 'blocked') {
                $error = "Your account has been blocked. Please contact admin.";
            } else {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_pic'] = $user['profile_pic'];
                
                // Redirect based on role
                $redirect_page = "../" . $user['role'] . "/index.php";
                header("Location: $redirect_page");
                exit();
            }
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <div class="form-container">
        <div class="form-box">
            <div class="logo text-center mb-3">
                <i class="fas fa-recycle"></i>
                <span>EcoTrack</span>
            </div>
            
            <h2>Welcome Back!</h2>
            <p>Login to access your dashboard</p>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['registered']) && $_GET['registered'] == 'success'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Registration successful! Please login.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Logged out successfully!
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div style="position: relative;">
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               placeholder="Enter your password"
                               required>
                        <i class="fas fa-eye" 
                           id="togglePassword" 
                           onclick="togglePassword('password', 'togglePassword')"
                           style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: rgba(255,255,255,0.5);"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

                <div class="form-footer">
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>

                <div class="form-footer">
                    Don't have an account? <a href="register.php">Register Now</a>
                </div>

                <div class="form-footer">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </form>

            <!-- Demo Credentials -->
            <div style="margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.05); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                <p style="margin: 0; font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Demo Accounts:
                </p>
                <p style="margin: 5px 0; font-size: 12px; color: rgba(255,255,255,0.8);">
                    <strong>Admin:</strong> admin@ecotrack.com / admin123
                </p>
                <p style="margin: 5px 0; font-size: 12px; color: rgba(255,255,255,0.8);">
                    <strong>Citizen:</strong> john@example.com / user123
                </p>
                <p style="margin: 5px 0; font-size: 12px; color: rgba(255,255,255,0.8);">
                    <strong>Collector:</strong> rajesh@ecotrack.com / collector123
                </p>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        // Client-side validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!email || !password) {
                e.preventDefault();
                showAlert('All fields are required!', 'danger');
                return false;
            }
            
            if (!validateEmail(email)) {
                e.preventDefault();
                showAlert('Please enter a valid email address!', 'danger');
                return false;
            }
        });
    </script>
</body>
</html>