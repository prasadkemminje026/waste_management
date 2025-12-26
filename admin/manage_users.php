<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'block') {
        $query = "UPDATE users SET status = 'blocked' WHERE id = $user_id AND role = 'citizen'";
        if (mysqli_query($conn, $query)) {
            $success = "Citizen blocked successfully!";
        }
    } elseif ($action == 'activate') {
        $query = "UPDATE users SET status = 'active' WHERE id = $user_id AND role = 'citizen'";
        if (mysqli_query($conn, $query)) {
            $success = "Citizen activated successfully!";
        }
    } elseif ($action == 'delete') {
        // Check if user has any pending requests
        $check_query = "SELECT COUNT(*) as count FROM pickup_requests 
                       WHERE user_id = $user_id AND status IN ('pending', 'scheduled', 'in_progress')";
        $check_result = mysqli_query($conn, $check_query);
        $check_data = mysqli_fetch_assoc($check_result);
        
        if ($check_data['count'] > 0) {
            $error = "Cannot delete citizen with active pickup requests!";
        } else {
            $query = "DELETE FROM users WHERE id = $user_id AND role = 'citizen'";
            if (mysqli_query($conn, $query)) {
                $success = "Citizen deleted successfully!";
            }
        }
    }
}

// Get all citizens with statistics
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$query = "SELECT u.*, 
          (SELECT COUNT(*) FROM pickup_requests WHERE user_id = u.id) as total_requests,
          (SELECT COUNT(*) FROM pickup_requests WHERE user_id = u.id AND status = 'completed') as completed_requests,
          (SELECT COUNT(*) FROM pickup_requests WHERE user_id = u.id AND status = 'pending') as pending_requests
          FROM users u 
          WHERE u.role = 'citizen'";

if (!empty($search)) {
    $query .= " AND (u.full_name LIKE '%$search%' OR u.email LIKE '%$search%' OR u.phone LIKE '%$search%')";
}

if (!empty($status_filter)) {
    $query .= " AND u.status = '$status_filter'";
}

$query .= " ORDER BY u.created_at DESC";
$users_result = mysqli_query($conn, $query);

// Get overall statistics
$total_citizens = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'citizen'"));
$active_citizens = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'citizen' AND status = 'active'"));
$blocked_citizens = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'citizen' AND status = 'blocked'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Citizens - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .view-details-btn {
            cursor: pointer;
            color: #3b82f6;
            text-decoration: underline;
        }
        .view-details-btn:hover {
            color: #4ade80;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 30px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-close {
            float: right;
            font-size: 24px;
            cursor: pointer;
            color: #fff;
        }
    </style>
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
                    <li><a href="manage_users.php" class="active"><i class="fas fa-users"></i><span>Manage Citizens</span></a></li>
                    <li><a href="manage_collectors.php"><i class="fas fa-user-tie"></i><span>Manage Collectors</span></a></li>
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
                    <h1>Manage Citizens</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View and manage all registered citizens</p>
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

            <!-- Statistics Cards -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value"><?php echo $total_citizens; ?></div>
                    <div class="stat-label">Total Citizens</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-value"><?php echo $active_citizens; ?></div>
                    <div class="stat-label">Active</div>
                </div>

                <div class="stat-card danger">
                    <div class="stat-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div class="stat-value"><?php echo $blocked_citizens; ?></div>
                    <div class="stat-label">Blocked</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-value"><?php echo mysqli_num_rows($users_result); ?></div>
                    <div class="stat-label">Showing</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="content-card">
                <form method="GET" action="">
                    <div class="form-row">
                        <div class="search-bar" style="max-width: 100%;">
                            <i class="fas fa-search"></i>
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Search by name, email or phone..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="blocked" <?php echo $status_filter == 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                            </select>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="manage_users.php" class="btn btn-outline">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Citizens Table -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Citizens List (<?php echo mysqli_num_rows($users_result); ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Requests</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($users_result) > 0): ?>
                                <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 35px; height: 35px; font-size: 14px;">
                                                    <?php echo getUserInitials($user['full_name']); ?>
                                                </div>
                                                <span class="view-details-btn" onclick="viewUserDetails(<?php echo $user['id']; ?>, '<?php echo addslashes(htmlspecialchars($user['full_name'])); ?>', '<?php echo addslashes(htmlspecialchars($user['email'])); ?>', '<?php echo addslashes(htmlspecialchars($user['phone'])); ?>', '<?php echo addslashes(htmlspecialchars($user['address'])); ?>', '<?php echo date('M d, Y', strtotime($user['created_at'])); ?>', <?php echo $user['total_requests']; ?>, <?php echo $user['completed_requests']; ?>, <?php echo $user['pending_requests']; ?>)">
                                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                        <td>
                                            <span class="badge badge-info">
                                                Total: <?php echo $user['total_requests']; ?>
                                            </span>
                                            <span class="badge badge-completed" style="margin-left: 5px;">
                                                Done: <?php echo $user['completed_requests']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $user['status'] == 'active' ? 'active' : 'blocked'; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($user['status'] == 'active'): ?>
                                                    <a href="?action=block&id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-warning btn-icon"
                                                       title="Block Citizen"
                                                       onclick="return confirm('Block this citizen? They will not be able to login.')">
                                                        <i class="fas fa-ban"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="?action=activate&id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-success btn-icon"
                                                       title="Activate Citizen"
                                                       onclick="return confirm('Activate this citizen?')">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                                   class="btn btn-danger btn-icon"
                                                   title="Delete Citizen"
                                                   onclick="return confirm('Delete this citizen permanently? This cannot be undone!')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <h3>No Citizens Found</h3>
                                        <p>Try adjusting your search or filters</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- User Details Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3 style="margin-top: 0; color: #fff;">Citizen Details</h3>
            
            <div style="padding: 20px; background: rgba(255,255,255,0.05); border-radius: 12px; margin-bottom: 20px;">
                <div style="text-align: center; margin-bottom: 20px;">
                    <div class="user-avatar" style="width: 80px; height: 80px; font-size: 32px; margin: 0 auto 15px;">
                        <span id="modal-initials"></span>
                    </div>
                    <h4 style="margin: 0; color: #fff;" id="modal-name"></h4>
                </div>

                <div style="display: grid; gap: 15px;">
                    <div style="padding: 12px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">EMAIL</p>
                        <p style="margin: 5px 0; color: #fff;" id="modal-email"></p>
                    </div>

                    <div style="padding: 12px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">PHONE</p>
                        <p style="margin: 5px 0; color: #fff;" id="modal-phone"></p>
                    </div>

                    <div style="padding: 12px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">ADDRESS</p>
                        <p style="margin: 5px 0; color: #fff;" id="modal-address"></p>
                    </div>

                    <div style="padding: 12px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">MEMBER SINCE</p>
                        <p style="margin: 5px 0; color: #fff;" id="modal-joined"></p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                <div style="text-align: center; padding: 15px; background: rgba(74, 222, 128, 0.1); border-radius: 10px; border: 1px solid rgba(74, 222, 128, 0.3);">
                    <div style="font-size: 28px; font-weight: 800; color: #4ade80;" id="modal-total"></div>
                    <p style="margin: 5px 0; color: rgba(255,255,255,0.7); font-size: 13px;">Total Requests</p>
                </div>
                <div style="text-align: center; padding: 15px; background: rgba(34, 197, 94, 0.1); border-radius: 10px; border: 1px solid rgba(34, 197, 94, 0.3);">
                    <div style="font-size: 28px; font-weight: 800; color: #22c55e;" id="modal-completed"></div>
                    <p style="margin: 5px 0; color: rgba(255,255,255,0.7); font-size: 13px;">Completed</p>
                </div>
                <div style="text-align: center; padding: 15px; background: rgba(251, 191, 36, 0.1); border-radius: 10px; border: 1px solid rgba(251, 191, 36, 0.3);">
                    <div style="font-size: 28px; font-weight: 800; color: #fbbf24;" id="modal-pending"></div>
                    <p style="margin: 5px 0; color: rgba(255,255,255,0.7); font-size: 13px;">Pending</p>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function viewUserDetails(id, name, email, phone, address, joined, total, completed, pending) {
            document.getElementById('modal-name').textContent = name;
            document.getElementById('modal-email').textContent = email;
            document.getElementById('modal-phone').textContent = phone;
            document.getElementById('modal-address').textContent = address;
            document.getElementById('modal-joined').textContent = joined;
            document.getElementById('modal-total').textContent = total;
            document.getElementById('modal-completed').textContent = completed;
            document.getElementById('modal-pending').textContent = pending;
            
            // Set initials
            const words = name.split(' ');
            let initials = '';
            if (words.length >= 2) {
                initials = words[0].charAt(0).toUpperCase() + words[1].charAt(0).toUpperCase();
            } else {
                initials = name.substring(0, 2).toUpperCase();
            }
            document.getElementById('modal-initials').textContent = initials;
            
            document.getElementById('userModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('userModal').classList.remove('active');
        }

        // Close modal on outside click
        document.getElementById('userModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>