<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

// Date filters
$date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($conn, $_GET['date_from']) : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($conn, $_GET['date_to']) : date('Y-m-d');

// Overall Statistics
$stats = [];

// Total Users
$query = "SELECT COUNT(*) as count FROM users WHERE role = 'citizen'";
$stats['total_citizens'] = mysqli_fetch_assoc(mysqli_query($conn, $query))['count'];

// Total Collectors
$query = "SELECT COUNT(*) as count FROM users WHERE role = 'collector'";
$stats['total_collectors'] = mysqli_fetch_assoc(mysqli_query($conn, $query))['count'];

// Total Requests in period
$query = "SELECT COUNT(*) as count FROM pickup_requests 
          WHERE pickup_date BETWEEN '$date_from' AND '$date_to'";
$stats['period_requests'] = mysqli_fetch_assoc(mysqli_query($conn, $query))['count'];

// Completed in period
$query = "SELECT COUNT(*) as count FROM pickup_requests 
          WHERE status = 'completed' AND pickup_date BETWEEN '$date_from' AND '$date_to'";
$stats['period_completed'] = mysqli_fetch_assoc(mysqli_query($conn, $query))['count'];

// Pending
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'pending'";
$stats['pending'] = mysqli_fetch_assoc(mysqli_query($conn, $query))['count'];

// Waste by Type
$query = "SELECT waste_type, COUNT(*) as count FROM pickup_requests 
          WHERE pickup_date BETWEEN '$date_from' AND '$date_to' 
          GROUP BY waste_type";
$waste_data = mysqli_query($conn, $query);
$waste_stats = [];
while ($row = mysqli_fetch_assoc($waste_data)) {
    $waste_stats[$row['waste_type']] = $row['count'];
}

// Top Performing Collectors
$query = "SELECT u.full_name, 
          COUNT(pr.id) as total_tasks,
          SUM(CASE WHEN pr.status = 'completed' THEN 1 ELSE 0 END) as completed,
          AVG(f.rating) as avg_rating
          FROM users u
          LEFT JOIN pickup_requests pr ON u.id = pr.assigned_to
          LEFT JOIN feedback f ON u.id = f.collector_id
          WHERE u.role = 'collector'
          GROUP BY u.id
          ORDER BY completed DESC
          LIMIT 5";
$top_collectors = mysqli_query($conn, $query);

// Recent Activities
$query = "SELECT pr.*, u.full_name as citizen_name, c.full_name as collector_name
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          LEFT JOIN users c ON pr.assigned_to = c.id
          ORDER BY pr.updated_at DESC
          LIMIT 10";
$recent_activities = mysqli_query($conn, $query);

$completion_rate = $stats['period_requests'] > 0 
    ? round(($stats['period_completed'] / $stats['period_requests']) * 100) 
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <li><a href="manage_collectors.php"><i class="fas fa-user-tie"></i><span>Manage Collectors</span></a></li>
                    <li><a href="manage_requests.php"><i class="fas fa-tasks"></i><span>Pickup Requests</span></a></li>
                    <li><a href="complaints.php"><i class="fas fa-exclamation-triangle"></i><span>Complaints</span></a></li>
                    <li><a href="announcements.php"><i class="fas fa-bullhorn"></i><span>Announcements</span></a></li>
                    <li><a href="reports.php" class="active"><i class="fas fa-chart-bar"></i><span>Reports</span></a></li>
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
                    <h1>Reports & Analytics</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View system performance and statistics</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Date Filter -->
            <div class="content-card">
                <form method="GET" action="">
                    <div class="form-row">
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
                                <i class="fas fa-filter"></i> Generate Report
                            </button>
                            <button type="button" onclick="window.print()" class="btn btn-outline">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Stats Overview -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_citizens']; ?></div>
                    <div class="stat-label">Total Citizens</div>
                </div>

                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_collectors']; ?></div>
                    <div class="stat-label">Total Collectors</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['period_requests']; ?></div>
                    <div class="stat-label">Period Requests</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['period_completed']; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>

            <!-- Performance Card -->
            <div class="content-card" style="background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.1)); border: 1px solid rgba(74, 222, 128, 0.3);">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; padding: 10px 0;">
                    <div style="text-align: center;">
                        <div style="font-size: 48px; font-weight: 800; color: #4ade80;">
                            <?php echo $completion_rate; ?>%
                        </div>
                        <p style="margin: 5px 0; color: rgba(255,255,255,0.7);">Completion Rate</p>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 48px; font-weight: 800; color: #fbbf24;">
                            <?php echo $stats['pending']; ?>
                        </div>
                        <p style="margin: 5px 0; color: rgba(255,255,255,0.7);">Pending Requests</p>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 48px; font-weight: 800; color: #3b82f6;">
                            <?php 
                            $avg_per_day = $stats['period_requests'] > 0 
                                ? round($stats['period_requests'] / max(1, (strtotime($date_to) - strtotime($date_from)) / 86400)) 
                                : 0;
                            echo $avg_per_day;
                            ?>
                        </div>
                        <p style="margin: 5px 0; color: rgba(255,255,255,0.7);">Avg Requests/Day</p>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 30px;">
                <div class="content-card">
                    <div class="card-header">
                        <h3>Waste Type Distribution</h3>
                    </div>
                    <canvas id="wasteChart"></canvas>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3>Top Performing Collectors</h3>
                    </div>
                    <?php if (mysqli_num_rows($top_collectors) > 0): ?>
                        <div style="display: flex; flex-direction: column; gap: 15px; padding: 10px 0;">
                            <?php $rank = 1; while ($collector = mysqli_fetch_assoc($top_collectors)): ?>
                                <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 12px;">
                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px;">
                                        <?php echo $rank++; ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <h5 style="margin: 0; color: #fff;"><?php echo htmlspecialchars($collector['full_name']); ?></h5>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                            <?php echo $collector['completed']; ?> completed | 
                                            <?php echo $collector['avg_rating'] ? round($collector['avg_rating'], 1) : 'N/A'; ?> ⭐
                                        </p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; padding: 40px; color: rgba(255,255,255,0.5);">No data available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Recent Activities</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Citizen</th>
                                <th>Waste Type</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Collector</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_activities) > 0): ?>
                                <?php while ($activity = mysqli_fetch_assoc($recent_activities)): ?>
                                    <tr>
                                        <td>#<?php echo $activity['id']; ?></td>
                                        <td><?php echo htmlspecialchars($activity['citizen_name']); ?></td>
                                        <td style="text-transform: capitalize;"><?php echo $activity['waste_type']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($activity['pickup_date'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php 
                                                echo $activity['status'] == 'completed' ? 'completed' : 
                                                    ($activity['status'] == 'pending' ? 'pending' : 
                                                    ($activity['status'] == 'in_progress' ? 'progress' : 'scheduled'));
                                            ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $activity['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $activity['collector_name'] ?: '-'; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">No recent activities</td>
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

        // Waste Type Chart
        const wasteCtx = document.getElementById('wasteChart').getContext('2d');
        new Chart(wasteCtx, {
            type: 'doughnut',
            data: {
                labels: ['Plastic', 'Food', 'E-Waste', 'Hazardous', 'General', 'Recyclable'],
                datasets: [{
                    data: [
                        <?php echo isset($waste_stats['plastic']) ? $waste_stats['plastic'] : 0; ?>,
                        <?php echo isset($waste_stats['food']) ? $waste_stats['food'] : 0; ?>,
                        <?php echo isset($waste_stats['e-waste']) ? $waste_stats['e-waste'] : 0; ?>,
                        <?php echo isset($waste_stats['hazardous']) ? $waste_stats['hazardous'] : 0; ?>,
                        <?php echo isset($waste_stats['general']) ? $waste_stats['general'] : 0; ?>,
                        <?php echo isset($waste_stats['recyclable']) ? $waste_stats['recyclable'] : 0; ?>
                    ],
                    backgroundColor: ['#4ade80', '#fbbf24', '#f43f5e', '#8b5cf6', '#64748b', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'rgba(255, 255, 255, 0.9)', padding: 15 }
                    }
                }
            }
        });
    </script>
</body>
</html>