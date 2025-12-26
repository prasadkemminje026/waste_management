<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('citizen');

// Get User Statistics
$stats = [];

// Total Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$stats['total_requests'] = mysqli_fetch_assoc($result)['count'];

// Pending Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE user_id = $user_id AND status = 'pending'";
$result = mysqli_query($conn, $query);
$stats['pending'] = mysqli_fetch_assoc($result)['count'];

// Completed Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE user_id = $user_id AND status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['completed'] = mysqli_fetch_assoc($result)['count'];

// In Progress
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE user_id = $user_id AND status IN ('scheduled', 'in_progress')";
$result = mysqli_query($conn, $query);
$stats['in_progress'] = mysqli_fetch_assoc($result)['count'];

// Recent Requests
$query = "SELECT pr.*, c.full_name as collector_name, c.phone as collector_phone
          FROM pickup_requests pr
          LEFT JOIN users c ON pr.assigned_to = c.id
          WHERE pr.user_id = $user_id
          ORDER BY pr.created_at DESC
          LIMIT 5";
$recent_requests = mysqli_query($conn, $query);

// Upcoming Pickups
$query = "SELECT pr.*, c.full_name as collector_name, c.phone as collector_phone
          FROM pickup_requests pr
          LEFT JOIN users c ON pr.assigned_to = c.id
          WHERE pr.user_id = $user_id 
          AND pr.status IN ('scheduled', 'in_progress')
          AND pr.pickup_date >= CURDATE()
          ORDER BY pr.pickup_date ASC, pr.pickup_time ASC
          LIMIT 3";
$upcoming_pickups = mysqli_query($conn, $query);

// Recent Announcements
$query = "SELECT * FROM announcements 
          WHERE expires_at >= CURDATE() OR expires_at IS NULL
          ORDER BY created_at DESC LIMIT 3";
$announcements = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EcoTrack</title>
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
                        <a href="request_pickup.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Request Pickup</span>
                        </a>
                    </li>
                    <li>
                        <a href="track_pickup.php">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Track Pickups</span>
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
                    <li>
                        <a href="feedback.php">
                            <i class="fas fa-star"></i>
                            <span>Feedback</span>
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
                    <h1>Dashboard</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo getUserInitials($user_name); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Citizen</p>
                    </div>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_requests']; ?></div>
                    <div class="stat-label">Total Requests</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['pending']; ?></div>
                    <div class="stat-label">Pending</div>
                </div>

                <div class="stat-card info">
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

            <!-- Two Column Layout -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
                <!-- Upcoming Pickups -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Upcoming Pickups</h3>
                        <a href="track_pickup.php" class="btn btn-primary btn-sm">View All</a>
                    </div>

                    <?php if (mysqli_num_rows($upcoming_pickups) > 0): ?>
                        <?php while ($pickup = mysqli_fetch_assoc($upcoming_pickups)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 15px; border-left: 4px solid #4ade80;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                    <div>
                                        <h4 style="margin: 0; color: #fff; font-size: 16px;">
                                            <?php echo ucfirst($pickup['waste_type']); ?> Waste
                                        </h4>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                            Quantity: <?php echo htmlspecialchars($pickup['quantity']); ?>
                                        </p>
                                    </div>
                                    <span class="badge badge-<?php 
                                        echo $pickup['status'] == 'scheduled' ? 'scheduled' : 'progress';
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $pickup['status'])); ?>
                                    </span>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.1);">
                                    <div>
                                        <i class="fas fa-calendar" style="color: #4ade80; margin-right: 5px;"></i>
                                        <span style="font-size: 14px;"><?php echo date('M d, Y', strtotime($pickup['pickup_date'])); ?></span>
                                    </div>
                                    <div>
                                        <i class="fas fa-clock" style="color: #4ade80; margin-right: 5px;"></i>
                                        <span style="font-size: 14px;"><?php echo date('h:i A', strtotime($pickup['pickup_time'])); ?></span>
                                    </div>
                                </div>
                                <?php if ($pickup['collector_name']): ?>
                                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.1);">
                                        <i class="fas fa-user-tie" style="color: #4ade80; margin-right: 5px;"></i>
                                        <span style="font-size: 14px;">Collector: <?php echo htmlspecialchars($pickup['collector_name']); ?></span>
                                        <br>
                                        <i class="fas fa-phone" style="color: #4ade80; margin-right: 5px; margin-top: 5px;"></i>
                                        <span style="font-size: 14px;"><?php echo htmlspecialchars($pickup['collector_phone']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 40px 20px;">
                            <i class="fas fa-calendar-check"></i>
                            <h3>No Upcoming Pickups</h3>
                            <p>Request a pickup to see it here</p>
                            <a href="request_pickup.php" class="btn btn-primary btn-sm" style="margin-top: 15px;">
                                <i class="fas fa-plus"></i> Request Pickup
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Announcements -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Announcements</h3>
                    </div>

                    <?php if (mysqli_num_rows($announcements) > 0): ?>
                        <?php while ($announcement = mysqli_fetch_assoc($announcements)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 15px; border-left: 4px solid <?php 
                                echo $announcement['type'] == 'urgent' ? '#f43f5e' : 
                                    ($announcement['type'] == 'warning' ? '#fbbf24' : 
                                    ($announcement['type'] == 'event' ? '#8b5cf6' : '#3b82f6'));
                            ?>;">
                                <div style="display: flex; align-items: start; gap: 10px;">
                                    <i class="fas fa-<?php 
                                        echo $announcement['type'] == 'urgent' ? 'exclamation-triangle' : 
                                            ($announcement['type'] == 'warning' ? 'exclamation-circle' : 
                                            ($announcement['type'] == 'event' ? 'calendar' : 'info-circle'));
                                    ?>" style="color: <?php 
                                        echo $announcement['type'] == 'urgent' ? '#f43f5e' : 
                                            ($announcement['type'] == 'warning' ? '#fbbf24' : 
                                            ($announcement['type'] == 'event' ? '#8b5cf6' : '#3b82f6'));
                                    ?>; font-size: 20px; margin-top: 3px;"></i>
                                    <div style="flex: 1;">
                                        <h4 style="margin: 0 0 8px 0; color: #fff; font-size: 16px;">
                                            <?php echo htmlspecialchars($announcement['title']); ?>
                                        </h4>
                                        <p style="margin: 0; color: rgba(255,255,255,0.7); font-size: 14px; line-height: 1.5;">
                                            <?php echo htmlspecialchars($announcement['content']); ?>
                                        </p>
                                        <p style="margin: 10px 0 0 0; color: rgba(255,255,255,0.5); font-size: 12px;">
                                            <i class="fas fa-clock"></i> <?php echo date('M d, Y', strtotime($announcement['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 40px 20px;">
                            <i class="fas fa-bullhorn"></i>
                            <h3>No Announcements</h3>
                            <p>Check back later for updates</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Requests -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Recent Requests</h3>
                    <a href="history.php" class="btn btn-primary btn-sm">View All</a>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Waste Type</th>
                                <th>Quantity</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th>Collector</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_requests) > 0): ?>
                                <?php while ($request = mysqli_fetch_assoc($recent_requests)): ?>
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
                                                : '<span style="color: rgba(255,255,255,0.4);">Not Assigned</span>';
                                            ?>
                                        </td>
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
                                    <td colspan="7" class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h3>No Requests Yet</h3>
                                        <p>Request your first pickup to get started</p>
                                        <a href="request_pickup.php" class="btn btn-primary btn-sm" style="margin-top: 15px;">
                                            <i class="fas fa-plus"></i> Request Pickup
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Eco Tips -->
            <div class="content-card" style="background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.1)); border: 1px solid rgba(74, 222, 128, 0.3);">
                <div class="card-header" style="border-bottom-color: rgba(74, 222, 128, 0.2);">
                    <h3><i class="fas fa-lightbulb" style="color: #4ade80;"></i> Eco Tips</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                    <div style="padding: 15px;">
                        <h4 style="color: #4ade80; margin-bottom: 10px;">♻️ Reduce, Reuse, Recycle</h4>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
                            Follow the 3 R's to minimize waste. Reduce consumption, reuse items, and recycle properly.
                        </p>
                    </div>
                    <div style="padding: 15px;">
                        <h4 style="color: #4ade80; margin-bottom: 10px;">🗑️ Separate Your Waste</h4>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
                            Sort waste into categories: plastic, food, e-waste, and recyclables for better management.
                        </p>
                    </div>
                    <div style="padding: 15px;">
                        <h4 style="color: #4ade80; margin-bottom: 10px;">🌱 Compost Food Waste</h4>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
                            Turn food waste into nutrient-rich compost for plants. It's eco-friendly and reduces landfill waste.
                        </p>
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