<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('collector');

$success = '';
$error = '';

// Get user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);

// Get performance stats
$stats_query = "SELECT 
                COUNT(*) as total_assigned,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status IN ('scheduled', 'in_progress') THEN 1 ELSE 0 END) as active
                FROM pickup_requests 
                WHERE assigned_to = $user_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get average rating
$rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_ratings 
                FROM feedback WHERE collector_id = $user_id";
$rating_result = mysqli_query($conn, $rating_query);
$rating_data = mysqli_fetch_assoc($rating_result);

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    
    if (empty($full_name) || empty($phone) || empty($address)) {
        $error = "All fields are required!";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be 10 digits!";
    } else {
        $update_query = "UPDATE users SET 
                        full_name = '$full_name',
                        phone = '$phone',
                        address = '$address'
                        WHERE id = $user_id";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['user_name'] = $full_name;
            $success = "Profile updated successfully!";
            $user_data['full_name'] = $full_name;
            $user_data['phone'] = $phone;
            $user_data['address'] = $address;
        } else {
            $error = "Failed to update profile!";
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All password fields are required!";
    } elseif (md5($current_password) != $user_data['password']) {
        $error = "Current password is incorrect!";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters!";
    } elseif ($new_password != $confirm_password) {
        $error = "New passwords do not match!";
    } else {
        $hashed_password = md5($new_password);
        $update_query = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
        
        if (mysqli_query($conn, $update_query)) {
            $success = "Password changed successfully!";
        } else {
            $error = "Failed to change password!";
        }
    }
}

$avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
$completion_rate = $stats['total_assigned'] > 0 ? round(($stats['completed'] / $stats['total_assigned']) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-recycle"></i>
                    <span>EcoTrack</span>
                </div>
            </div>

            <nav class="sidebar-menu">
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                    <li><a href="view_tasks.php"><i class="fas fa-tasks"></i><span>My Tasks</span></a></li>
                    <li><a href="routes.php"><i class="fas fa-map-marked-alt"></i><span>Route Map</span></a></li>
                    <li><a href="history.php"><i class="fas fa-history"></i><span>History</span></a></li>
                    <li><a href="profile.php" class="active"><i class="fas fa-user-circle"></i><span>My Profile</span></a></li>
                    <li class="logout">
                        <a href="../auth/logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard-header">
                <div>
                    <h1>My Profile</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Manage your account and view performance</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Waste Collector</p>
                    </div>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
                <!-- Profile Card -->
                <div>
                    <div class="content-card" style="height: fit-content; margin-bottom: 30px;">
                        <div style="text-align: center; padding: 20px 0;">
                            <div class="user-avatar" style="width: 100px; height: 100px; font-size: 42px; margin: 0 auto 20px;">
                                <?php echo getUserInitials($user_data['full_name']); ?>
                            </div>
                            <h3 style="margin: 0; color: #fff;"><?php echo htmlspecialchars($user_data['full_name']); ?></h3>
                            <p style="margin: 5px 0; color: rgba(255,255,255,0.6);"><?php echo htmlspecialchars($user_data['email']); ?></p>
                            <span class="badge badge-active" style="margin-top: 10px;">
                                Active Collector
                            </span>
                        </div>

                        <div style="padding: 20px 0; border-top: 1px solid rgba(255,255,255,0.1);">
                            <div style="margin-bottom: 15px;">
                                <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Member Since</p>
                                <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                    <?php echo date('M d, Y', strtotime($user_data['created_at'])); ?>
                                </p>
                            </div>
                            <div>
                                <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Contact</p>
                                <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                    <?php echo htmlspecialchars($user_data['phone']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Stats -->
                    <div class="content-card" style="background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.1)); border: 1px solid rgba(74, 222, 128, 0.3);">
                        <div class="card-header" style="border-bottom-color: rgba(74, 222, 128, 0.2);">
                            <h3><i class="fas fa-chart-line" style="color: #4ade80;"></i> Performance</h3>
                        </div>

                        <div style="text-align: center; padding: 20px 0;">
                            <div style="margin-bottom: 25px;">
                                <div style="font-size: 48px; font-weight: 800; color: #fbbf24; margin-bottom: 5px;">
                                    <?php echo $avg_rating; ?> <i class="fas fa-star" style="font-size: 32px;"></i>
                                </div>
                                <p style="margin: 0; color: rgba(255,255,255,0.7);">
                                    Average Rating (<?php echo $rating_data['total_ratings']; ?> reviews)
                                </p>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding-top: 20px; border-top: 1px solid rgba(74, 222, 128, 0.2);">
                                <div>
                                    <div style="font-size: 32px; font-weight: 800; color: #4ade80;">
                                        <?php echo $stats['completed']; ?>
                                    </div>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.7); font-size: 13px;">Completed</p>
                                </div>
                                <div>
                                    <div style="font-size: 32px; font-weight: 800; color: #3b82f6;">
                                        <?php echo $completion_rate; ?>%
                                    </div>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.7); font-size: 13px;">Success Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Forms -->
                <div>
                    <!-- Personal Information -->
                    <div class="content-card">
                        <div class="card-header">
                            <h3><i class="fas fa-user"></i> Personal Information</h3>
                        </div>

                        <form method="POST" action="">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="full_name">Full Name *</label>
                                    <input type="text" 
                                           name="full_name" 
                                           id="full_name" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($user_data['full_name']); ?>"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($user_data['email']); ?>"
                                           disabled
                                           style="opacity: 0.6; cursor: not-allowed;">
                                    <small style="color: rgba(255,255,255,0.5); font-size: 12px;">
                                        Email cannot be changed
                                    </small>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" 
                                       name="phone" 
                                       id="phone" 
                                       class="form-control" 
                                       value="<?php echo htmlspecialchars($user_data['phone']); ?>"
                                       pattern="[0-9]{10}"
                                       maxlength="10"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="address">Address *</label>
                                <textarea name="address" 
                                          id="address" 
                                          class="form-control" 
                                          rows="4" 
                                          required><?php echo htmlspecialchars($user_data['address']); ?></textarea>
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </form>
                    </div>

                    <!-- Change Password -->
                    <div class="content-card" style="margin-top: 30px;">
                        <div class="card-header">
                            <h3><i class="fas fa-lock"></i> Change Password</h3>
                        </div>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="current_password">Current Password *</label>
                                <div style="position: relative;">
                                    <input type="password" 
                                           name="current_password" 
                                           id="current_password" 
                                           class="form-control"
                                           required>
                                    <i class="fas fa-eye" 
                                       id="toggleCurrent"
                                       onclick="togglePassword('current_password', 'toggleCurrent')"
                                       style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: rgba(255,255,255,0.5);"></i>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="new_password">New Password *</label>
                                    <div style="position: relative;">
                                        <input type="password" 
                                               name="new_password" 
                                               id="new_password" 
                                               class="form-control"
                                               minlength="6"
                                               required>
                                        <i class="fas fa-eye" 
                                           id="toggleNew"
                                           onclick="togglePassword('new_password', 'toggleNew')"
                                           style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: rgba(255,255,255,0.5);"></i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password *</label>
                                    <div style="position: relative;">
                                        <input type="password" 
                                               name="confirm_password" 
                                               id="confirm_password" 
                                               class="form-control"
                                               minlength="6"
                                               required>
                                        <i class="fas fa-eye" 
                                           id="toggleConfirm"
                                           onclick="togglePassword('confirm_password', 'toggleConfirm')"
                                           style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: rgba(255,255,255,0.5);"></i>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" name="change_password" class="btn btn-warning">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>