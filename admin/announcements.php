<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Create Announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_announcement'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $expires_at = !empty($_POST['expires_at']) ? mysqli_real_escape_string($conn, $_POST['expires_at']) : NULL;
    
    if (empty($title) || empty($content)) {
        $error = "Title and content are required!";
    } else {
        $expires_sql = $expires_at ? "'$expires_at'" : 'NULL';
        $query = "INSERT INTO announcements (title, content, type, created_by, expires_at) 
                 VALUES ('$title', '$content', '$type', $user_id, $expires_sql)";
        
        if (mysqli_query($conn, $query)) {
            $success = "Announcement created successfully!";
        } else {
            $error = "Failed to create announcement!";
        }
    }
}

// Handle Delete
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $announcement_id = intval($_GET['delete']);
    $query = "DELETE FROM announcements WHERE id = $announcement_id";
    if (mysqli_query($conn, $query)) {
        $success = "Announcement deleted!";
    }
}

// Get all announcements
$query = "SELECT a.*, u.full_name as created_by_name
          FROM announcements a
          JOIN users u ON a.created_by = u.id
          ORDER BY a.created_at DESC";
$announcements_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Admin</title>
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
                    <li><a href="complaints.php"><i class="fas fa-exclamation-triangle"></i><span>Complaints</span></a></li>
                    <li><a href="announcements.php" class="active"><i class="fas fa-bullhorn"></i><span>Announcements</span></a></li>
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
                    <h1>Manage Announcements</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Create and manage system announcements</p>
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

            <!-- Create Announcement Form -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Create New Announcement</h3>
                    <button onclick="toggleForm()" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> New Announcement
                    </button>
                </div>

                <form method="POST" action="" id="announcementForm" style="display: none;">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Announcement title" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="type">Type *</label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="info">Info</option>
                                <option value="warning">Warning</option>
                                <option value="event">Event</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="expires_at">Expires On (Optional)</label>
                            <input type="date" name="expires_at" id="expires_at" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Content *</label>
                        <textarea name="content" id="content" class="form-control" rows="5" placeholder="Announcement content..." required></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="create_announcement" class="btn btn-primary">
                            <i class="fas fa-bullhorn"></i> Create Announcement
                        </button>
                        <button type="button" onclick="toggleForm()" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Announcements List -->
            <div class="content-card">
                <div class="card-header">
                    <h3>All Announcements (<?php echo mysqli_num_rows($announcements_result); ?>)</h3>
                </div>

                <?php if (mysqli_num_rows($announcements_result) > 0): ?>
                    <div style="display: grid; gap: 20px;">
                        <?php while ($announcement = mysqli_fetch_assoc($announcements_result)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; border-left: 4px solid <?php 
                                echo $announcement['type'] == 'urgent' ? '#f43f5e' : 
                                    ($announcement['type'] == 'warning' ? '#fbbf24' : 
                                    ($announcement['type'] == 'event' ? '#8b5cf6' : '#3b82f6'));
                            ?>;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                                            <h4 style="margin: 0; color: #fff; font-size: 20px;">
                                                <?php echo htmlspecialchars($announcement['title']); ?>
                                            </h4>
                                            <span class="badge badge-<?php 
                                                echo $announcement['type'] == 'urgent' ? 'rejected' : 
                                                    ($announcement['type'] == 'warning' ? 'pending' : 
                                                    ($announcement['type'] == 'event' ? 'progress' : 'scheduled'));
                                            ?>">
                                                <?php echo ucfirst($announcement['type']); ?>
                                            </span>
                                        </div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                            <i class="fas fa-user"></i> Created by <?php echo htmlspecialchars($announcement['created_by_name']); ?> 
                                            on <?php echo date('M d, Y', strtotime($announcement['created_at'])); ?>
                                        </p>
                                    </div>
                                    <a href="?delete=<?php echo $announcement['id']; ?>" 
                                       class="btn btn-danger btn-icon"
                                       onclick="return confirm('Delete this announcement?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>

                                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px; margin-bottom: 15px;">
                                    <p style="margin: 0; color: rgba(255,255,255,0.9); line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                                    </p>
                                </div>

                                <?php if ($announcement['expires_at']): ?>
                                    <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 13px;">
                                        <i class="fas fa-clock"></i> Expires on: <?php echo date('M d, Y', strtotime($announcement['expires_at'])); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-bullhorn"></i>
                        <h3>No Announcements</h3>
                        <p>Create your first announcement using the form above</p>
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

        function toggleForm() {
            const form = document.getElementById('announcementForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>