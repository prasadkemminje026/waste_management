<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $complaint_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'resolve') {
        $query = "UPDATE complaints SET status = 'resolved', resolved_at = NOW() WHERE id = $complaint_id";
        if (mysqli_query($conn, $query)) {
            $success = "Complaint marked as resolved!";
        }
    } elseif ($action == 'progress') {
        $query = "UPDATE complaints SET status = 'in_progress' WHERE id = $complaint_id";
        if (mysqli_query($conn, $query)) {
            $success = "Complaint status updated!";
        }
    } elseif ($action == 'delete') {
        $query = "DELETE FROM complaints WHERE id = $complaint_id";
        if (mysqli_query($conn, $query)) {
            $success = "Complaint deleted!";
        }
    }
}

// Get all complaints
$query = "SELECT c.*, u.full_name as user_name, u.email, u.phone,
          pr.id as request_id
          FROM complaints c
          JOIN users u ON c.user_id = u.id
          LEFT JOIN pickup_requests pr ON c.request_id = pr.id
          ORDER BY 
          CASE 
              WHEN c.status = 'open' THEN 1
              WHEN c.status = 'in_progress' THEN 2
              ELSE 3
          END,
          c.created_at DESC";
$complaints_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints - Admin</title>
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
                    <li><a href="manage_collectors.php"><i class="fas fa-user-tie"></i><span>Manage Collectors</span></a></li>
                    <li><a href="manage_requests.php"><i class="fas fa-tasks"></i><span>Pickup Requests</span></a></li>
                    <li><a href="complaints.php" class="active"><i class="fas fa-exclamation-triangle"></i><span>Complaints</span></a></li>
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
                    <h1>Manage Complaints</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View and resolve user complaints</p>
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

            <div class="content-card">
                <div class="card-header">
                    <h3>All Complaints (<?php echo mysqli_num_rows($complaints_result); ?>)</h3>
                </div>

                <?php if (mysqli_num_rows($complaints_result) > 0): ?>
                    <div style="display: grid; gap: 20px;">
                        <?php while ($complaint = mysqli_fetch_assoc($complaints_result)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; border-left: 4px solid <?php 
                                echo $complaint['status'] == 'resolved' ? '#4ade80' : 
                                    ($complaint['status'] == 'in_progress' ? '#fbbf24' : '#f43f5e');
                            ?>;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                    <div>
                                        <h4 style="margin: 0; color: #fff; font-size: 20px;">
                                            Complaint #<?php echo $complaint['id']; ?>
                                        </h4>
                                        <p style="margin: 5px 0; color: rgba(255,255,255,0.6);">
                                            <?php echo htmlspecialchars($complaint['subject']); ?>
                                        </p>
                                    </div>
                                    <span class="badge badge-<?php 
                                        echo $complaint['status'] == 'resolved' ? 'completed' : 
                                            ($complaint['status'] == 'in_progress' ? 'progress' : 'pending');
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                    </span>
                                </div>

                                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 20px;">
                                    <p style="margin: 0; color: rgba(255,255,255,0.9); line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($complaint['description'])); ?>
                                    </p>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">SUBMITTED BY</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <?php echo htmlspecialchars($complaint['user_name']); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">CONTACT</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <?php echo htmlspecialchars($complaint['phone']); ?>
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">SUBMITTED ON</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600;">
                                            <?php echo date('M d, Y h:i A', strtotime($complaint['created_at'])); ?>
                                        </p>
                                    </div>
                                    <?php if ($complaint['resolved_at']): ?>
                                        <div>
                                            <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">RESOLVED ON</p>
                                            <p style="margin: 5px 0; color: #4ade80; font-weight: 600;">
                                                <?php echo date('M d, Y h:i A', strtotime($complaint['resolved_at'])); ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <?php if ($complaint['status'] == 'open'): ?>
                                        <a href="?action=progress&id=<?php echo $complaint['id']; ?>" 
                                           class="btn btn-warning btn-sm"
                                           onclick="return confirm('Mark this complaint as in progress?')">
                                            <i class="fas fa-tasks"></i> Mark In Progress
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($complaint['status'] != 'resolved'): ?>
                                        <a href="?action=resolve&id=<?php echo $complaint['id']; ?>" 
                                           class="btn btn-success btn-sm"
                                           onclick="return confirm('Mark this complaint as resolved?')">
                                            <i class="fas fa-check"></i> Mark Resolved
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="?action=delete&id=<?php echo $complaint['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this complaint?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-smile"></i>
                        <h3>No Complaints</h3>
                        <p>Great! No complaints to handle at the moment</p>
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