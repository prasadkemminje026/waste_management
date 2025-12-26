<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('citizen');

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$waste_type_filter = isset($_GET['waste_type']) ? mysqli_real_escape_string($conn, $_GET['waste_type']) : '';
$date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($conn, $_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($conn, $_GET['date_to']) : '';

// Get all pickup requests
$query = "SELECT pr.*, c.full_name as collector_name
          FROM pickup_requests pr
          LEFT JOIN users c ON pr.assigned_to = c.id
          WHERE pr.user_id = $user_id";

if (!empty($status_filter)) {
    $query .= " AND pr.status = '$status_filter'";
}

if (!empty($waste_type_filter)) {
    $query .= " AND pr.waste_type = '$waste_type_filter'";
}

if (!empty($date_from)) {
    $query .= " AND pr.pickup_date >= '$date_from'";
}

if (!empty($date_to)) {
    $query .= " AND pr.pickup_date <= '$date_to'";
}

$query .= " ORDER BY pr.created_at DESC";
$history_result = mysqli_query($conn, $query);

// Get statistics
$total_completed = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE user_id = $user_id AND status = 'completed'"));
$total_pending = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE user_id = $user_id AND status = 'pending'"));
$total_rejected = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pickup_requests WHERE user_id = $user_id AND status = 'rejected'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request History - EcoTrack</title>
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
                    <li><a href="request_pickup.php"><i class="fas fa-plus-circle"></i><span>Request Pickup</span></a></li>
                    <li><a href="track_pickup.php"><i class="fas fa-map-marker-alt"></i><span>Track Pickups</span></a></li>
                    <li><a href="history.php" class="active"><i class="fas fa-history"></i><span>History</span></a></li>
                    <li><a href="profile.php"><i class="fas fa-user-circle"></i><span>My Profile</span></a></li>
                    <li><a href="feedback.php"><i class="fas fa-star"></i><span>Feedback</span></a></li>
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
                    <h1>Request History</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View all your waste collection requests</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Citizen</p>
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
                    <div class="stat-value"><?php echo $total_pending; ?></div>
                    <div class="stat-label">Pending</div>
                </div>

                <div class="stat-card danger">
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $total_rejected; ?></div>
                    <div class="stat-label">Rejected</div>
                </div>

                <div class="stat-card info">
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
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="in_progress" <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Waste Type</label>
                            <select name="waste_type" class="form-control">
                                <option value="">All Types</option>
                                <option value="plastic" <?php echo $waste_type_filter == 'plastic' ? 'selected' : ''; ?>>Plastic</option>
                                <option value="food" <?php echo $waste_type_filter == 'food' ? 'selected' : ''; ?>>Food</option>
                                <option value="e-waste" <?php echo $waste_type_filter == 'e-waste' ? 'selected' : ''; ?>>E-Waste</option>
                                <option value="hazardous" <?php echo $waste_type_filter == 'hazardous' ? 'selected' : ''; ?>>Hazardous</option>
                                <option value="general" <?php echo $waste_type_filter == 'general' ? 'selected' : ''; ?>>General</option>
                                <option value="recyclable" <?php echo $waste_type_filter == 'recyclable' ? 'selected' : ''; ?>>Recyclable</option>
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
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="history.php" class="btn btn-outline">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- History Table -->
            <div class="content-card">
                <div class="card-header">
                    <h3>All Requests (<?php echo mysqli_num_rows($history_result); ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Waste Type</th>
                                <th>Quantity</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th>Collector</th>
                                <th>Requested On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($history_result) > 0): ?>
                                <?php 
                                mysqli_data_seek($history_result, 0);
                                while ($request = mysqli_fetch_assoc($history_result)): 
                                ?>
                                    <tr>
                                        <td>#<?php echo $request['id']; ?></td>
                                        <td style="text-transform: capitalize;">
                                            <?php echo htmlspecialchars($request['waste_type']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($request['quantity']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($request['pickup_date'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $request['status'] == 'completed' ? 'completed' : 
                                                    ($request['status'] == 'pending' ? 'pending' : 
                                                    ($request['status'] == 'in_progress' ? 'progress' : 
                                                    ($request['status'] == 'scheduled' ? 'scheduled' : 'rejected')));
                                            ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $request['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            echo $request['collector_name'] 
                                                ? htmlspecialchars($request['collector_name']) 
                                                : '<span style="color: rgba(255,255,255,0.4);">-</span>';
                                            ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                        <td>
                                            <a href="track_pickup.php?id=<?php echo $request['id']; ?>" 
                                               class="btn btn-primary btn-icon"
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-history"></i>
                                        <h3>No Requests Found</h3>
                                        <p>Try adjusting your filters or make a new request</p>
                                        <a href="request_pickup.php" class="btn btn-primary btn-sm" style="margin-top: 15px;">
                                            <i class="fas fa-plus-circle"></i> Request Pickup
                                        </a>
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