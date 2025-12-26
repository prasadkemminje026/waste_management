<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('collector');

// Get Collector Statistics
$stats = [];

// Total Assigned
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE assigned_to = $user_id";
$result = mysqli_query($conn, $query);
$stats['total_assigned'] = mysqli_fetch_assoc($result)['count'];

// Pending (Scheduled but not started)
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE assigned_to = $user_id AND status = 'scheduled'";
$result = mysqli_query($conn, $query);
$stats['pending'] = mysqli_fetch_assoc($result)['count'];

// In Progress
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE assigned_to = $user_id AND status = 'in_progress'";
$result = mysqli_query($conn, $query);
$stats['in_progress'] = mysqli_fetch_assoc($result)['count'];

// Completed
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE assigned_to = $user_id AND status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['completed'] = mysqli_fetch_assoc($result)['count'];

// Today's Tasks
$query = "SELECT COUNT(*) as count FROM pickup_requests 
          WHERE assigned_to = $user_id 
          AND pickup_date = CURDATE()
          AND status IN ('scheduled', 'in_progress')";
$result = mysqli_query($conn, $query);
$stats['today'] = mysqli_fetch_assoc($result)['count'];

// Get Today's Pickups
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, u.email, u.address as citizen_address
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id 
          AND pr.pickup_date = CURDATE()
          AND pr.status IN ('scheduled', 'in_progress')
          ORDER BY pr.pickup_time ASC";
$todays_tasks = mysqli_query($conn, $query);

// Get Upcoming Tasks
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, u.email
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id 
          AND pr.pickup_date > CURDATE()
          AND pr.status = 'scheduled'
          ORDER BY pr.pickup_date ASC, pr.pickup_time ASC
          LIMIT 5";
$upcoming_tasks = mysqli_query($conn, $query);

// Get Recent Completed
$query = "SELECT pr.*, u.full_name as citizen_name
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id 
          AND pr.status = 'completed'
          ORDER BY pr.updated_at DESC
          LIMIT 5";
$recent_completed = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collector Dashboard - EcoTrack</title>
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
                    <li>
                        <a href="index.php" class="active">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="view_tasks.php">
                            <i class="fas fa-tasks"></i>
                            <span>My Tasks</span>
                        </a>
                    </li>
                    <li>
                        <a href="routes.php">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Route Map</span>
                        </a>
                    </li>
                    <li>
                        <a href="history.php">
                            <i class="fas fa-history"></i>
                            <span>History</span>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php">
                            <i class="fas fa-user-circle"></i>
                            <span>My Profile</span>
                        </a>
                    </li>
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
            <!-- Header -->
            <div class="dashboard-header">
                <div>
                    <h1>Good Day, <?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>! 💪</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Ready to make the city cleaner today?</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo getUserInitials($user_name); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Waste Collector</p>
                    </div>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['today']; ?></div>
                    <div class="stat-label">Today's Tasks</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_assigned']; ?></div>
                    <div class="stat-label">Total Assigned</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['in_progress']; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['completed']; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>

            <!-- Today's Tasks -->
            <div class="content-card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-day" style="color: #fbbf24;"></i> Today's Pickups</h3>
                    <a href="view_tasks.php" class="btn btn-primary btn-sm">View All Tasks</a>
                </div>

                <?php if (mysqli_num_rows($todays_tasks) > 0): ?>
                    <div style="display: grid; gap: 20px;">
                        <?php while ($task = mysqli_fetch_assoc($todays_tasks)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; border-left: 4px solid <?php 
                                echo $task['priority'] == 'urgent' ? '#f43f5e' : '#4ade80';
                            ?>;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                    <div>
                                        <h4 style="margin: 0; color: #fff; font-size: 18px;">
                                            Request #<?php echo $task['id']; ?>
                                            <?php if ($task['priority'] == 'urgent'): ?>
                                                <span class="badge badge-rejected" style="margin-left: 10px;">URGENT</span>
                                            <?php endif; ?>
                                        </h4>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6);">
                                            <?php echo ucfirst($task['waste_type']); ?> Waste - <?php echo htmlspecialchars($task['quantity']); ?>
                                        </p>
                                    </div>
                                    <span class="badge badge-<?php echo $task['status'] == 'scheduled' ? 'scheduled' : 'progress'; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                    </span>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 12px;">CITIZEN</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <i class="fas fa-user" style="color: #4ade80;"></i>
                                            <?php echo htmlspecialchars($task['citizen_name']); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 12px;">CONTACT</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <a href="tel:<?php echo $task['phone']; ?>" style="color: #4ade80; text-decoration: none;">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($task['phone']); ?>
                                            </a>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 12px;">PICKUP TIME</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <i class="fas fa-clock" style="color: #4ade80;"></i>
                                            <?php echo date('h:i A', strtotime($task['pickup_time'])); ?>
                                        </p>
                                    </div>
                                </div>

                                <div style="padding: 12px; background: rgba(255,255,255,0.03); border-radius: 8px; margin-bottom: 15px;">
                                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 12px;">ADDRESS</p>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.9);">
                                        <i class="fas fa-map-marker-alt" style="color: #4ade80;"></i>
                                        <?php echo htmlspecialchars($task['citizen_address']); ?>
                                    </p>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <?php if ($task['status'] == 'scheduled'): ?>
                                        <a href="view_tasks.php?start=<?php echo $task['id']; ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-play"></i> Start Pickup
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($task['status'] == 'in_progress'): ?>
                                        <a href="view_tasks.php?complete=<?php echo $task['id']; ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Mark Complete
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="routes.php?task=<?php echo $task['id']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-map"></i> View on Map
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding: 50px 20px;">
                        <i class="fas fa-calendar-check"></i>
                        <h3>No Tasks for Today</h3>
                        <p>Check upcoming tasks or wait for new assignments</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Two Column Layout -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
                <!-- Upcoming Tasks -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Upcoming Tasks</h3>
                        <a href="view_tasks.php" class="btn btn-primary btn-sm">View All</a>
                    </div>

                    <?php if (mysqli_num_rows($upcoming_tasks) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($upcoming_tasks)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 15px; border-left: 3px solid #3b82f6;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                    <div style="flex: 1;">
                                        <h5 style="margin: 0; color: #fff; font-size: 16px;">
                                            #<?php echo $task['id']; ?> - <?php echo htmlspecialchars($task['citizen_name']); ?>
                                        </h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                            <?php echo ucfirst($task['waste_type']); ?>
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: space-between; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.1);">
                                    <span style="font-size: 13px; color: rgba(255,255,255,0.7);">
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($task['pickup_date'])); ?>
                                    </span>
                                    <span style="font-size: 13px; color: rgba(255,255,255,0.7);">
                                        <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($task['pickup_time'])); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 40px 20px;">
                            <i class="fas fa-tasks"></i>
                            <h3>No Upcoming Tasks</h3>
                            <p>New assignments will appear here</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Recent Completed -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Recently Completed</h3>
                        <a href="history.php" class="btn btn-primary btn-sm">View History</a>
                    </div>

                    <?php if (mysqli_num_rows($recent_completed) > 0): ?>
                        <?php while ($task = mysqli_fetch_assoc($recent_completed)): ?>
                            <div style="background: rgba(74, 222, 128, 0.1); border-radius: 12px; padding: 20px; margin-bottom: 15px; border-left: 3px solid #4ade80;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div>
                                        <h5 style="margin: 0; color: #fff; font-size: 16px;">
                                            #<?php echo $task['id']; ?> - <?php echo htmlspecialchars($task['citizen_name']); ?>
                                        </h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                            <?php echo ucfirst($task['waste_type']); ?> - <?php echo htmlspecialchars($task['quantity']); ?>
                                        </p>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.5); font-size: 12px;">
                                            <i class="fas fa-check-circle" style="color: #4ade80;"></i>
                                            Completed: <?php echo date('M d, Y', strtotime($task['updated_at'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 40px 20px;">
                            <i class="fas fa-check-circle"></i>
                            <h3>No Completed Tasks Yet</h3>
                            <p>Start working on your assigned tasks</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Performance Overview -->
            <div class="content-card" style="background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.1)); border: 1px solid rgba(74, 222, 128, 0.3);">
                <div class="card-header" style="border-bottom-color: rgba(74, 222, 128, 0.2);">
                    <h3><i class="fas fa-chart-line" style="color: #4ade80;"></i> Your Performance</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; padding: 10px 0;">
                    <div style="text-align: center;">
                        <div style="font-size: 42px; font-weight: 800; color: #4ade80; margin-bottom: 5px;">
                            <?php echo $stats['completed']; ?>
                        </div>
                        <p style="margin: 0; color: rgba(255,255,255,0.7);">Total Completed</p>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 42px; font-weight: 800; color: #3b82f6; margin-bottom: 5px;">
                            <?php echo $stats['pending']; ?>
                        </div>
                        <p style="margin: 0; color: rgba(255,255,255,0.7);">Pending Tasks</p>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 42px; font-weight: 800; color: #fbbf24; margin-bottom: 5px;">
                            <?php 
                            $completion_rate = $stats['total_assigned'] > 0 
                                ? round(($stats['completed'] / $stats['total_assigned']) * 100) 
                                : 0;
                            echo $completion_rate . '%';
                            ?>
                        </div>
                        <p style="margin: 0; color: rgba(255,255,255,0.7);">Completion Rate</p>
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
    </script>
</body>
</html>