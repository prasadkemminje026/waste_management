<?php
session_start();
require_once '../config/database.php';

$error = '';
$success = '';

// Handle Forgot Password Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    // Validation
    if (empty($email)) {
        $error = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Check if email exists
        $query = "SELECT id, full_name FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) == 1) {
            // In a real application, you would:
            // 1. Generate a unique reset token
            // 2. Store it in database with expiry time
            // 3. Send password reset email with link
            // 4. User clicks link and resets password
            
            // For now, we'll show a success message
            $success = "Password reset instructions have been sent to your email address.";
            
            // Note: In production, implement actual email sending using PHPMailer
            // Example code structure:
            /*
            $reset_token = bin2hex(random_bytes(32));
            $token_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            $update = "UPDATE users SET reset_token = '$reset_token', token_expiry = '$token_expiry' WHERE email = '$email'";
            mysqli_query($conn, $update);
            
            // Send email with reset link
            $reset_link = "http://yourdomain.com/auth/reset_password.php?token=$reset_token";
            // Use PHPMailer to send email
            */
            
        } else {
            // Don't reveal if email exists or not (security best practice)
            $success = "If this email exists in our system, you will receive password reset instructions.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - EcoTrack</title>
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
            
            <h2>Forgot Password?</h2>
            <p>Enter your email and we'll send you reset instructions</p>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="forgotForm">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           placeholder="Enter your registered email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-paper-plane"></i> Send Reset Instructions
                </button>

                <div class="form-footer">
                    Remember your password? <a href="login.php">Login Here</a>
                </div>

                <div class="form-footer">
                    <a href="../index.php">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </form>

            <!-- Info Box -->
            <div style="margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.05); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                <p style="margin: 0; font-size: 13px; color: rgba(255,255,255,0.7); line-height: 1.6;">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> This is a demo version. In production, this would send an actual password reset email with a secure link.
                </p>
                <p style="margin: 10px 0 0 0; font-size: 13px; color: rgba(255,255,255,0.7);">
                    For demo purposes, please contact admin to reset your password.
                </p>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        // Form validation
        document.getElementById('forgotForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            
            if (!email) {
                e.preventDefault();
                showAlert('Email is required!', 'danger');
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