<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';

// Check if user is admin
checkRole('admin');

// Get Statistics
$stats = [];

// Total Users (Citizens)
$query = "SELECT COUNT(*) as count FROM users WHERE role = 'citizen'";
$result = mysqli_query($conn, $query);
$stats['citizens'] = mysqli_fetch_assoc($result)['count'];

// Total Collectors
$query = "SELECT COUNT(*) as count FROM users WHERE role = 'collector'";
$result = mysqli_query($conn, $query);
$stats['collectors'] = mysqli_fetch_assoc($result)['count'];

// Total Pickup Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests";
$result = mysqli_query($conn, $query);
$stats['total_requests'] = mysqli_fetch_assoc($result)['count'];

// Pending Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
$stats['pending_requests'] = mysqli_fetch_assoc($result)['count'];

// Completed Requests
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'completed'";
$result = mysqli_query($conn, $query);
$stats['completed_requests'] = mysqli_fetch_assoc($result)['count'];

// In Progress
$query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'in_progress'";
$result = mysqli_query($conn, $query);
$stats['in_progress'] = mysqli_fetch_assoc($result)['count'];

// Open Complaints
$query = "SELECT COUNT(*) as count FROM complaints WHERE status IN ('open', 'in_progress')";
$result = mysqli_query($conn, $query);
$stats['open_complaints'] = mysqli_fetch_assoc($result)['count'];

// Recent Requests (Last 10)
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, 
          c.full_name as collector_name
          FROM pickup_requests pr
          LEFT JOIN users u ON pr.user_id = u.id
          LEFT JOIN users c ON pr.assigned_to = c.id
          ORDER BY pr.created_at DESC
          LIMIT 10";
$recent_requests = mysqli_query($conn, $query);

// Requests by Status (for chart)
$query = "SELECT status, COUNT(*) as count FROM pickup_requests GROUP BY status";
$status_data = mysqli_query($conn, $query);
$status_stats = [];
while ($row = mysqli_fetch_assoc($status_data)) {
    $status_stats[$row['status']] = $row['count'];
}

// Waste Type Distribution
$query = "SELECT waste_type, COUNT(*) as count FROM pickup_requests GROUP BY waste_type";
$waste_type_data = mysqli_query($conn, $query);
$waste_stats = [];
while ($row = mysqli_fetch_assoc($waste_type_data)) {
    $waste_stats[$row['waste_type']] = $row['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EcoTrack</title>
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

    <!-- Mobile Menu Toggle -->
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
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="manage_users.php">
                            <i class="fas fa-users"></i>
                            <span>Manage Citizens</span>
                        </a>
                    </li>
                    <li>
                        <a href="manage_collectors.php">
                            <i class="fas fa-user-tie"></i>
                            <span>Manage Collectors</span>
                        </a>
                    </li>
                    <li>
                        <a href="manage_requests.php">
                            <i class="fas fa-tasks"></i>
                            <span>Pickup Requests</span>
                        </a>
                    </li>
                    <li>
                        <a href="complaints.php">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Complaints</span>
                        </a>
                    </li>
                    <li>
                        <a href="announcements.php">
                            <i class="fas fa-bullhorn"></i>
                            <span>Announcements</span>
                        </a>
                    </li>
                    <li>
                        <a href="reports.php">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                    <li>
                        <a href="recycling_centers.php">
                            <i class="fas fa-building"></i>
                            <span>Recycling Centers</span>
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
                    <h1>Admin Dashboard</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo getUserInitials($user_name); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['citizens']; ?></div>
                    <div class="stat-label">Total Citizens</div>
                </div>

                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['collectors']; ?></div>
                    <div class="stat-label">Total Collectors</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_requests']; ?></div>
                    <div class="stat-label">Total Requests</div>
                </div>

                <div class="stat-card danger">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['pending_requests']; ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
            </div>

            <!-- Secondary Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['completed_requests']; ?></div>
                    <div class="stat-label">Completed</div>
                </div>

                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['in_progress']; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>

                <div class="stat-card danger">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['open_complaints']; ?></div>
                    <div class="stat-label">Open Complaints</div>
                </div>

                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-value">
                        <?php 
                        $completion_rate = $stats['total_requests'] > 0 
                            ? round(($stats['completed_requests'] / $stats['total_requests']) * 100) 
                            : 0;
                        echo $completion_rate . '%';
                        ?>
                    </div>
                    <div class="stat-label">Completion Rate</div>
                </div>
            </div>

            <!-- Charts Row -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 30px;">
                <!-- Status Distribution Chart -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Requests by Status</h3>
                    </div>
                    <canvas id="statusChart"></canvas>
                </div>

                <!-- Waste Type Chart -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Waste Type Distribution</h3>
                    </div>
                    <canvas id="wasteTypeChart"></canvas>
                </div>
            </div>

            <!-- Recent Requests -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Recent Pickup Requests</h3>
                    <a href="manage_requests.php" class="btn btn-primary btn-sm">
                        View All
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Citizen</th>
                                <th>Phone</th>
                                <th>Waste Type</th>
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
                                        <td><?php echo htmlspecialchars($request['citizen_name']); ?></td>
                                        <td><?php echo htmlspecialchars($request['phone']); ?></td>
                                        <td>
                                            <span style="text-transform: capitalize;">
                                                <?php echo htmlspecialchars($request['waste_type']); ?>
                                            </span>
                                        </td>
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
                                                : '<span style="color: rgba(255,255,255,0.5);">Not Assigned</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="manage_requests.php?view=<?php echo $request['id']; ?>" 
                                                   class="btn btn-primary btn-icon" 
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($request['status'] == 'pending'): ?>
                                                <a href="manage_requests.php?assign=<?php echo $request['id']; ?>" 
                                                   class="btn btn-success btn-icon" 
                                                   title="Assign Collector">
                                                    <i class="fas fa-user-plus"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px; color: rgba(255,255,255,0.5);">
                                        <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                        No pickup requests yet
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
        // Toggle Sidebar for Mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Scheduled', 'In Progress', 'Completed', 'Rejected'],
                datasets: [{
                    data: [
                        <?php echo isset($status_stats['pending']) ? $status_stats['pending'] : 0; ?>,
                        <?php echo isset($status_stats['scheduled']) ? $status_stats['scheduled'] : 0; ?>,
                        <?php echo isset($status_stats['in_progress']) ? $status_stats['in_progress'] : 0; ?>,
                        <?php echo isset($status_stats['completed']) ? $status_stats['completed'] : 0; ?>,
                        <?php echo isset($status_stats['rejected']) ? $status_stats['rejected'] : 0; ?>
                    ],
                    backgroundColor: [
                        '#fbbf24',
                        '#3b82f6',
                        '#8b5cf6',
                        '#4ade80',
                        '#f43f5e'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: 'rgba(255, 255, 255, 0.9)',
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });

        // Waste Type Chart
        const wasteCtx = document.getElementById('wasteTypeChart').getContext('2d');
        new Chart(wasteCtx, {
            type: 'bar',
            data: {
                labels: ['Plastic', 'Food', 'E-Waste', 'Hazardous', 'General', 'Recyclable'],
                datasets: [{
                    label: 'Requests',
                    data: [
                        <?php echo isset($waste_stats['plastic']) ? $waste_stats['plastic'] : 0; ?>,
                        <?php echo isset($waste_stats['food']) ? $waste_stats['food'] : 0; ?>,
                        <?php echo isset($waste_stats['e-waste']) ? $waste_stats['e-waste'] : 0; ?>,
                        <?php echo isset($waste_stats['hazardous']) ? $waste_stats['hazardous'] : 0; ?>,
                        <?php echo isset($waste_stats['general']) ? $waste_stats['general'] : 0; ?>,
                        <?php echo isset($waste_stats['recyclable']) ? $waste_stats['recyclable'] : 0; ?>
                    ],
                    backgroundColor: 'rgba(74, 222, 128, 0.8)',
                    borderColor: '#4ade80',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>