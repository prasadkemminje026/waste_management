<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('citizen');

// Get all active pickups (not completed or rejected)
$query = "SELECT pr.*, c.full_name as collector_name, c.phone as collector_phone
          FROM pickup_requests pr
          LEFT JOIN users c ON pr.assigned_to = c.id
          WHERE pr.user_id = $user_id 
          AND pr.status NOT IN ('completed', 'rejected')
          ORDER BY pr.pickup_date ASC, pr.pickup_time ASC";
$active_pickups = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Pickups - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 50px;
            padding-bottom: 30px;
        }
        
        .timeline-item:last-child {
            padding-bottom: 0;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 30px;
            bottom: -10px;
            width: 2px;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .timeline-item:last-child::before {
            display: none;
        }
        
        .timeline-icon {
            position: absolute;
            left: 0;
            top: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            z-index: 1;
        }
        
        .timeline-icon.active {
            background: linear-gradient(135deg, #4ade80, #22c55e);
            color: #fff;
            box-shadow: 0 0 20px rgba(74, 222, 128, 0.5);
        }
        
        .timeline-icon.pending {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: rgba(255, 255, 255, 0.5);
        }
        
        .pickup-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .pickup-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(74, 222, 128, 0.5);
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>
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
                    <li><a href="track_pickup.php" class="active"><i class="fas fa-map-marker-alt"></i><span>Track Pickups</span></a></li>
                    <li><a href="history.php"><i class="fas fa-history"></i><span>History</span></a></li>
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
                    <h1>Track Your Pickups</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Monitor real-time status of your waste collection requests</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Citizen</p>
                    </div>
                </div>
            </div>

            <?php if (mysqli_num_rows($active_pickups) > 0): ?>
                <?php while ($pickup = mysqli_fetch_assoc($active_pickups)): ?>
                    <div class="pickup-card">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                            <div>
                                <h3 style="margin: 0; color: #fff; font-size: 24px;">
                                    Request #<?php echo $pickup['id']; ?>
                                </h3>
                                <p style="margin: 5px 0; color: rgba(255,255,255,0.6);">
                                    <?php echo ucfirst($pickup['waste_type']); ?> Waste
                                </p>
                            </div>
                            <span class="badge badge-<?php 
                                echo $pickup['status'] == 'pending' ? 'pending' : 
                                    ($pickup['status'] == 'scheduled' ? 'scheduled' : 'progress');
                            ?>" style="font-size: 14px; padding: 8px 16px;">
                                <?php echo ucfirst(str_replace('_', ' ', $pickup['status'])); ?>
                            </span>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <div>
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">PICKUP DATE</p>
                                <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                    <i class="fas fa-calendar" style="color: #4ade80;"></i>
                                    <?php echo date('M d, Y', strtotime($pickup['pickup_date'])); ?>
                                </p>
                            </div>
                            <div>
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">PICKUP TIME</p>
                                <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                    <i class="fas fa-clock" style="color: #4ade80;"></i>
                                    <?php echo date('h:i A', strtotime($pickup['pickup_time'])); ?>
                                </p>
                            </div>
                            <div>
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">QUANTITY</p>
                                <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                    <i class="fas fa-weight" style="color: #4ade80;"></i>
                                    <?php echo htmlspecialchars($pickup['quantity']); ?>
                                </p>
                            </div>
                            <div>
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">PRIORITY</p>
                                <p style="margin: 5px 0; color: #fff; font-size: 16px; font-weight: 600;">
                                    <i class="fas fa-flag" style="color: <?php echo $pickup['priority'] == 'urgent' ? '#f43f5e' : '#4ade80'; ?>;"></i>
                                    <?php echo ucfirst($pickup['priority']); ?>
                                </p>
                            </div>
                        </div>

                        <?php if ($pickup['collector_name']): ?>
                            <div style="padding: 20px; background: rgba(74, 222, 128, 0.1); border-radius: 12px; border: 1px solid rgba(74, 222, 128, 0.3); margin-bottom: 25px;">
                                <h4 style="margin: 0 0 15px 0; color: #4ade80;">
                                    <i class="fas fa-user-tie"></i> Assigned Collector
                                </h4>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">NAME</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px;">
                                            <?php echo htmlspecialchars($pickup['collector_name']); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">CONTACT</p>
                                        <p style="margin: 5px 0; color: #fff; font-size: 16px;">
                                            <a href="tel:<?php echo $pickup['collector_phone']; ?>" style="color: #4ade80; text-decoration: none;">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($pickup['collector_phone']); ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Status Timeline -->
                        <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <h4 style="margin: 0 0 20px 0; color: #fff;">
                                <i class="fas fa-tasks"></i> Status Timeline
                            </h4>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-icon active">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0; color: #4ade80;">Request Submitted</h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                            <?php echo date('M d, Y h:i A', strtotime($pickup['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-icon <?php echo in_array($pickup['status'], ['scheduled', 'in_progress']) ? 'active' : 'pending'; ?>">
                                        <i class="fas <?php echo in_array($pickup['status'], ['scheduled', 'in_progress']) ? 'fa-check' : 'fa-clock'; ?>"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0; color: <?php echo in_array($pickup['status'], ['scheduled', 'in_progress']) ? '#4ade80' : 'rgba(255,255,255,0.5)'; ?>;">
                                            Collector Assigned
                                        </h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                            <?php 
                                            if ($pickup['collector_name']) {
                                                echo "Assigned to " . htmlspecialchars($pickup['collector_name']);
                                            } else {
                                                echo "Waiting for assignment...";
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-icon <?php echo $pickup['status'] == 'in_progress' ? 'active' : 'pending'; ?>">
                                        <i class="fas <?php echo $pickup['status'] == 'in_progress' ? 'fa-check' : 'fa-clock'; ?>"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0; color: <?php echo $pickup['status'] == 'in_progress' ? '#4ade80' : 'rgba(255,255,255,0.5)'; ?>;">
                                            Pickup In Progress
                                        </h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                            <?php echo $pickup['status'] == 'in_progress' ? 'Collector is on the way' : 'Not started yet'; ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-icon pending">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0; color: rgba(255,255,255,0.5);">Completed</h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                            Waiting for completion...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($pickup['address']): ?>
                            <div style="margin-top: 20px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">PICKUP ADDRESS</p>
                                <p style="margin: 5px 0; color: #fff;">
                                    <i class="fas fa-map-marker-alt" style="color: #4ade80;"></i>
                                    <?php echo htmlspecialchars($pickup['address']); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($pickup['notes']): ?>
                            <div style="margin-top: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                                <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">ADDITIONAL NOTES</p>
                                <p style="margin: 5px 0; color: rgba(255,255,255,0.8);">
                                    <?php echo htmlspecialchars($pickup['notes']); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="content-card">
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>No Active Pickups</h3>
                        <p>You don't have any active pickup requests at the moment</p>
                        <a href="request_pickup.php" class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-plus-circle"></i> Request New Pickup
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Auto-refresh every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>