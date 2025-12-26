<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('collector');

$success = '';
$error = '';

// Handle Status Updates
if (isset($_GET['start']) && !empty($_GET['start'])) {
    $task_id = intval($_GET['start']);
    $query = "UPDATE pickup_requests SET status = 'in_progress' WHERE id = $task_id AND assigned_to = $user_id";
    if (mysqli_query($conn, $query)) {
        // Notify citizen
        $notif_query = "INSERT INTO notifications (user_id, title, message, type) 
                       SELECT user_id, 'Pickup Started', 'Collector has started your pickup request #$task_id', 'info'
                       FROM pickup_requests WHERE id = $task_id";
        mysqli_query($conn, $notif_query);
        $success = "Task started successfully!";
    }
}

if (isset($_GET['complete']) && !empty($_GET['complete'])) {
    $task_id = intval($_GET['complete']);
    $query = "UPDATE pickup_requests SET status = 'completed' WHERE id = $task_id AND assigned_to = $user_id";
    if (mysqli_query($conn, $query)) {
        // Notify citizen
        $notif_query = "INSERT INTO notifications (user_id, title, message, type) 
                       SELECT user_id, 'Pickup Completed', 'Your pickup request #$task_id has been completed successfully!', 'success'
                       FROM pickup_requests WHERE id = $task_id";
        mysqli_query($conn, $notif_query);
        $success = "Task completed successfully!";
    }
}

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$date_filter = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';

// Get all assigned tasks
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, u.email
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id";

if (!empty($status_filter)) {
    $query .= " AND pr.status = '$status_filter'";
}

if (!empty($date_filter)) {
    $query .= " AND pr.pickup_date = '$date_filter'";
}

$query .= " ORDER BY 
            CASE 
                WHEN pr.status = 'in_progress' THEN 1
                WHEN pr.status = 'scheduled' THEN 2
                ELSE 3
            END,
            pr.pickup_date ASC, 
            pr.pickup_time ASC";

$tasks_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - EcoTrack</title>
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
                    <li><a href="view_tasks.php" class="active"><i class="fas fa-tasks"></i><span>My Tasks</span></a></li>
                    <li><a href="routes.php"><i class="fas fa-map-marked-alt"></i><span>Route Map</span></a></li>
                    <li><a href="history.php"><i class="fas fa-history"></i><span>History</span></a></li>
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
                    <h1>My Tasks</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Manage all your assigned pickup tasks</p>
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

            <!-- Filters -->
            <div class="content-card">
                <form method="GET" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status Filter</label>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="in_progress" <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Date Filter</label>
                            <input type="date" name="date" class="form-control" value="<?php echo $date_filter; ?>">
                        </div>

                        <div style="display: flex; gap: 10px; align-items: end;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="view_tasks.php" class="btn btn-outline">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tasks List -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Assigned Tasks (<?php echo mysqli_num_rows($tasks_result); ?>)</h3>
                </div>

                <?php if (mysqli_num_rows($tasks_result) > 0): ?>
                    <div style="display: grid; gap: 20px;">
                        <?php while ($task = mysqli_fetch_assoc($tasks_result)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; border-left: 4px solid <?php 
                                echo $task['status'] == 'completed' ? '#4ade80' : 
                                    ($task['status'] == 'in_progress' ? '#8b5cf6' : 
                                    ($task['priority'] == 'urgent' ? '#f43f5e' : '#3b82f6'));
                            ?>;">
                                <!-- Header -->
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                    <div>
                                        <h4 style="margin: 0; color: #fff; font-size: 20px;">
                                            Request #<?php echo $task['id']; ?>
                                            <?php if ($task['priority'] == 'urgent'): ?>
                                                <span class="badge badge-rejected" style="margin-left: 10px; font-size: 12px;">URGENT</span>
                                            <?php endif; ?>
                                        </h4>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6);">
                                            <?php echo ucfirst($task['waste_type']); ?> Waste
                                        </p>
                                    </div>
                                    <span class="badge badge-<?php 
                                        echo $task['status'] == 'completed' ? 'completed' : 
                                            ($task['status'] == 'in_progress' ? 'progress' : 'scheduled');
                                    ?>" style="font-size: 13px; padding: 8px 15px;">
                                        <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                    </span>
                                </div>

                                <!-- Details Grid -->
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Citizen</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                            <i class="fas fa-user" style="color: #4ade80;"></i>
                                            <?php echo htmlspecialchars($task['citizen_name']); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Contact</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                            <a href="tel:<?php echo $task['phone']; ?>" style="color: #4ade80; text-decoration: none;">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($task['phone']); ?>
                                            </a>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Pickup Date</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                            <i class="fas fa-calendar" style="color: #4ade80;"></i>
                                            <?php echo date('M d, Y', strtotime($task['pickup_date'])); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Pickup Time</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                            <i class="fas fa-clock" style="color: #4ade80;"></i>
                                            <?php echo date('h:i A', strtotime($task['pickup_time'])); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Quantity</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                            <i class="fas fa-weight" style="color: #4ade80;"></i>
                                            <?php echo htmlspecialchars($task['quantity']); ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div style="padding: 15px; background: rgba(255,255,255,0.03); border-radius: 10px; margin-bottom: 20px;">
                                    <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px; text-transform: uppercase;">Address</p>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.9); line-height: 1.6;">
                                        <i class="fas fa-map-marker-alt" style="color: #4ade80;"></i>
                                        <?php echo htmlspecialchars($task['address']); ?>
                                    </p>
                                </div>

                                <?php if ($task['notes']): ?>
                                    <div style="padding: 15px; background: rgba(251, 191, 36, 0.1); border-radius: 10px; border: 1px solid rgba(251, 191, 36, 0.3); margin-bottom: 20px;">
                                        <p style="margin: 0; color: #fbbf24; font-size: 12px; text-transform: uppercase;">
                                            <i class="fas fa-sticky-note"></i> Additional Notes
                                        </p>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.9);">
                                            <?php echo htmlspecialchars($task['notes']); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>

                                <!-- Actions -->
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <?php if ($task['status'] == 'scheduled'): ?>
                                        <a href="?start=<?php echo $task['id']; ?>" 
                                           class="btn btn-primary"
                                           onclick="return confirm('Start this pickup task?')">
                                            <i class="fas fa-play"></i> Start Pickup
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($task['status'] == 'in_progress'): ?>
                                        <a href="?complete=<?php echo $task['id']; ?>" 
                                           class="btn btn-success"
                                           onclick="return confirm('Mark this task as completed?')">
                                            <i class="fas fa-check"></i> Mark Complete
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="routes.php?task=<?php echo $task['id']; ?>" class="btn btn-info">
                                        <i class="fas fa-map"></i> View on Map
                                    </a>

                                    <a href="tel:<?php echo $task['phone']; ?>" class="btn btn-outline">
                                        <i class="fas fa-phone"></i> Call Citizen
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-tasks"></i>
                        <h3>No Tasks Found</h3>
                        <p>No tasks match your current filters</p>
                        <a href="view_tasks.php" class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-redo"></i> View All Tasks
                        </a>
                    </div>
                <?php endif; ?>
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