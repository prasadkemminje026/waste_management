<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('collector');

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : 'completed';
$date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($conn, $_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($conn, $_GET['date_to']) : '';

// Get all completed requests
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id";

if (!empty($status_filter)) {
    $query .= " AND pr.status = '$status_filter'";
}

if (!empty($date_from)) {
    $query .= " AND pr.pickup_date >= '$date_from'";
}

if (!empty($date_to)) {
    $query .= " AND pr.pickup_date <= '$date_to'";
}

$query .= " ORDER BY pr.updated_at DESC";
$history_result = mysqli_query($conn, $query);

// Get statistics
$total_completed = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE assigned_to = $user_id AND status = 'completed'"));
$total_scheduled = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE assigned_to = $user_id AND status = 'scheduled'"));
$total_progress = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE assigned_to = $user_id AND status = 'in_progress'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - EcoTrack</title>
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
                    <li><a href="history.php" class="active"><i class="fas fa-history"></i><span>History</span></a></li>
                    <li><a href="profile.php"><i class="fas fa-user-circle"></i><span>My Profile</span></a></li>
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
                    <h1>Task History</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View all your completed and past tasks</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Waste Collector</p>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $total_completed; ?></div>
                    <div class="stat-label">Completed</div>
                </div>

                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value"><?php echo $total_scheduled; ?></div>
                    <div class="stat-label">Scheduled</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <div class="stat-value"><?php echo $total_progress; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-value"><?php echo mysqli_num_rows($history_result); ?></div>
                    <div class="stat-label">Total Shown</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="content-card">
                <form method="GET" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="in_progress" <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>">
                        </div>

                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>">
                        </div>

                        <div style="display: flex; gap: 10px; align-items: end;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="history.php" class="btn btn-outline">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- History Table -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Task History (<?php echo mysqli_num_rows($history_result); ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Citizen</th>
                                <th>Phone</th>
                                <th>Waste Type</th>
                                <th>Quantity</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th>Completed On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($history_result) > 0): ?>
                                <?php 
                                mysqli_data_seek($history_result, 0);
                                while ($task = mysqli_fetch_assoc($history_result)): 
                                ?>
                                    <tr>
                                        <td>#<?php echo $task['id']; ?></td>
                                        <td><?php echo htmlspecialchars($task['citizen_name']); ?></td>
                                        <td><?php echo htmlspecialchars($task['phone']); ?></td>
                                        <td style="text-transform: capitalize;">
                                            <?php echo htmlspecialchars($task['waste_type']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($task['quantity']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($task['pickup_date'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $task['status'] == 'completed' ? 'completed' : 
                                                    ($task['status'] == 'in_progress' ? 'progress' : 'scheduled');
                                            ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            if ($task['status'] == 'completed') {
                                                echo date('M d, Y', strtotime($task['updated_at']));
                                            } else {
                                                echo '<span style="color: rgba(255,255,255,0.4);">-</span>';
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-history"></i>
                                        <h3>No History Found</h3>
                                        <p>Complete some tasks to see them here</p>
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
    </script>
</body>
</html>