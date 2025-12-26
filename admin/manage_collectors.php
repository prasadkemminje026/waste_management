<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Add New Collector
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_collector'])) {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = trim($_POST['password']);
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    
    // Check if email exists
    $check = "SELECT id FROM users WHERE email = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) > 0) {
        $error = "Email already exists!";
    } else {
        $hashed_password = md5($password);
        $query = "INSERT INTO users (full_name, email, phone, password, role, address, status) 
                 VALUES ('$full_name', '$email', '$phone', '$hashed_password', 'collector', '$address', 'active')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Collector added successfully!";
        } else {
            $error = "Failed to add collector!";
        }
    }
}

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $collector_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'block') {
        $query = "UPDATE users SET status = 'blocked' WHERE id = $collector_id AND role = 'collector'";
        if (mysqli_query($conn, $query)) {
            $success = "Collector blocked successfully!";
        }
    } elseif ($action == 'activate') {
        $query = "UPDATE users SET status = 'active' WHERE id = $collector_id AND role = 'collector'";
        if (mysqli_query($conn, $query)) {
            $success = "Collector activated successfully!";
        }
    } elseif ($action == 'delete') {
        $query = "DELETE FROM users WHERE id = $collector_id AND role = 'collector'";
        if (mysqli_query($conn, $query)) {
            $success = "Collector deleted successfully!";
        }
    }
}

// Get all collectors with their stats
$query = "SELECT u.*, 
          (SELECT COUNT(*) FROM pickup_requests WHERE assigned_to = u.id) as total_assigned,
          (SELECT COUNT(*) FROM pickup_requests WHERE assigned_to = u.id AND status = 'completed') as total_completed
          FROM users u 
          WHERE u.role = 'collector'
          ORDER BY u.created_at DESC";
$collectors_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Collectors - Admin</title>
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
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li><a href="manage_users.php"><i class="fas fa-users"></i><span>Manage Citizens</span></a></li>
                    <li><a href="manage_collectors.php" class="active"><i class="fas fa-user-tie"></i><span>Manage Collectors</span></a></li>
                    <li><a href="manage_requests.php"><i class="fas fa-tasks"></i><span>Pickup Requests</span></a></li>
                    <li><a href="complaints.php"><i class="fas fa-exclamation-triangle"></i><span>Complaints</span></a></li>
                    <li><a href="announcements.php"><i class="fas fa-bullhorn"></i><span>Announcements</span></a></li>
                    <li><a href="reports.php"><i class="fas fa-chart-bar"></i><span>Reports</span></a></li>
                    <li><a href="recycling_centers.php"><i class="fas fa-building"></i><span>Recycling Centers</span></a></li>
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
                    <h1>Manage Collectors</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Add and manage waste collectors</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Administrator</p>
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

            <!-- Add New Collector Form -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Add New Collector</h3>
                    <button onclick="toggleForm()" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Collector
                    </button>
                </div>

                <form method="POST" action="" id="addCollectorForm" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" name="phone" id="phone" class="form-control" pattern="[0-9]{10}" maxlength="10" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" name="password" id="password" class="form-control" minlength="6" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Address *</label>
                            <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_collector" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Collector
                        </button>
                        <button type="button" onclick="toggleForm()" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Collectors Table -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Collectors List (<?php echo mysqli_num_rows($collectors_result); ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Total Assigned</th>
                                <th>Completed</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($collectors_result) > 0): ?>
                                <?php while ($collector = mysqli_fetch_assoc($collectors_result)): ?>
                                    <tr>
                                        <td>#<?php echo $collector['id']; ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 35px; height: 35px; font-size: 14px;">
                                                    <?php echo getUserInitials($collector['full_name']); ?>
                                                </div>
                                                <?php echo htmlspecialchars($collector['full_name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($collector['email']); ?></td>
                                        <td><?php echo htmlspecialchars($collector['phone']); ?></td>
                                        <td>
                                            <?php 
                                            $address = htmlspecialchars($collector['address']);
                                            echo strlen($address) > 25 ? substr($address, 0, 25) . '...' : $address;
                                            ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?php echo $collector['total_assigned']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-completed">
                                                <?php echo $collector['total_completed']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $collector['status'] == 'active' ? 'active' : 'blocked'; ?>">
                                                <?php echo ucfirst($collector['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($collector['status'] == 'active'): ?>
                                                    <a href="?action=block&id=<?php echo $collector['id']; ?>" 
                                                       class="btn btn-warning btn-icon"
                                                       title="Block Collector"
                                                       onclick="return confirm('Are you sure you want to block this collector?')">
                                                        <i class="fas fa-ban"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="?action=activate&id=<?php echo $collector['id']; ?>" 
                                                       class="btn btn-success btn-icon"
                                                       title="Activate Collector"
                                                       onclick="return confirm('Are you sure you want to activate this collector?')">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="?action=delete&id=<?php echo $collector['id']; ?>" 
                                                   class="btn btn-danger btn-icon"
                                                   title="Delete Collector"
                                                   onclick="return confirm('Are you sure you want to delete this collector?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="empty-state">
                                        <i class="fas fa-user-tie"></i>
                                        <h3>No collectors found</h3>
                                        <p>Add your first collector using the form above</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function toggleForm() {
            const form = document.getElementById('addCollectorForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        // Phone number validation
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>