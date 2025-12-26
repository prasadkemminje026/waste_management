<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Add Center
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_center'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $location = mysqli_real_escape_string($conn, trim($_POST['location']));
    $contact_phone = mysqli_real_escape_string($conn, trim($_POST['contact_phone']));
    $contact_email = mysqli_real_escape_string($conn, trim($_POST['contact_email']));
    $capacity = intval($_POST['capacity']);
    
    if (empty($name) || empty($location) || empty($contact_phone)) {
        $error = "Name, location, and phone are required!";
    } else {
        $query = "INSERT INTO recycling_centers (name, location, contact_phone, contact_email, capacity, status) 
                 VALUES ('$name', '$location', '$contact_phone', '$contact_email', $capacity, 'active')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Recycling center added successfully!";
        } else {
            $error = "Failed to add center!";
        }
    }
}

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $center_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'deactivate') {
        $query = "UPDATE recycling_centers SET status = 'inactive' WHERE id = $center_id";
        if (mysqli_query($conn, $query)) {
            $success = "Center deactivated!";
        }
    } elseif ($action == 'activate') {
        $query = "UPDATE recycling_centers SET status = 'active' WHERE id = $center_id";
        if (mysqli_query($conn, $query)) {
            $success = "Center activated!";
        }
    } elseif ($action == 'delete') {
        $query = "DELETE FROM recycling_centers WHERE id = $center_id";
        if (mysqli_query($conn, $query)) {
            $success = "Center deleted!";
        }
    }
}

// Get all centers
$query = "SELECT * FROM recycling_centers ORDER BY created_at DESC";
$centers_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycling Centers - Admin</title>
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
                    <li><a href="announcements.php"><i class="fas fa-bullhorn"></i><span>Announcements</span></a></li>
                    <li><a href="reports.php"><i class="fas fa-chart-bar"></i><span>Reports</span></a></li>
                    <li><a href="recycling_centers.php" class="active"><i class="fas fa-building"></i><span>Recycling Centers</span></a></li>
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
                    <h1>Recycling Centers</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Manage recycling centers and facilities</p>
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

            <!-- Add Center Form -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Add New Recycling Center</h3>
                    <button onclick="toggleForm()" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Center
                    </button>
                </div>

                <form method="POST" action="" id="centerForm" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Center Name *</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="contact_phone">Contact Phone *</label>
                            <input type="tel" name="contact_phone" id="contact_phone" class="form-control" pattern="[0-9]{10}" maxlength="10" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_email">Contact Email</label>
                            <input type="email" name="contact_email" id="contact_email" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="capacity">Capacity (tons)</label>
                            <input type="number" name="capacity" id="capacity" class="form-control" value="100">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="location">Location/Address *</label>
                        <textarea name="location" id="location" class="form-control" rows="3" required></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_center" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Center
                        </button>
                        <button type="button" onclick="toggleForm()" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Centers List -->
            <div class="content-card">
                <div class="card-header">
                    <h3>All Recycling Centers (<?php echo mysqli_num_rows($centers_result); ?>)</h3>
                </div>

                <?php if (mysqli_num_rows($centers_result) > 0): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
                        <?php while ($center = mysqli_fetch_assoc($centers_result)): ?>
                            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 25px; border: 1px solid rgba(255,255,255,0.1); transition: all 0.3s ease;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                    <div style="flex: 1;">
                                        <h4 style="margin: 0; color: #fff; font-size: 20px;">
                                            <?php echo htmlspecialchars($center['name']); ?>
                                        </h4>
                                        <span class="badge badge-<?php echo $center['status'] == 'active' ? 'active' : 'blocked'; ?>" style="margin-top: 8px;">
                                            <?php echo ucfirst($center['status']); ?>
                                        </span>
                                    </div>
                                </div>

                                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                                    <div style="display: flex; align-items: start; gap: 12px;">
                                        <i class="fas fa-map-marker-alt" style="color: #4ade80; margin-top: 3px; font-size: 16px;"></i>
                                        <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.5;">
                                            <?php echo htmlspecialchars($center['location']); ?>
                                        </p>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <i class="fas fa-phone" style="color: #4ade80; font-size: 16px;"></i>
                                        <p style="margin: 0; color: rgba(255,255,255,0.8);">
                                            <?php echo htmlspecialchars($center['contact_phone']); ?>
                                        </p>
                                    </div>

                                    <?php if ($center['contact_email']): ?>
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <i class="fas fa-envelope" style="color: #4ade80; font-size: 16px;"></i>
                                            <p style="margin: 0; color: rgba(255,255,255,0.8);">
                                                <?php echo htmlspecialchars($center['contact_email']); ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 10px; margin-bottom: 20px;">
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">CAPACITY</p>
                                        <p style="margin: 5px 0; color: #fff; font-weight: 600; font-size: 18px;">
                                            <?php echo $center['capacity']; ?> tons
                                        </p>
                                    </div>
                                    <div>
                                        <p style="margin: 0; color: rgba(255,255,255,0.5); font-size: 12px;">CURRENT LOAD</p>
                                        <p style="margin: 5px 0; color: #fbbf24; font-weight: 600; font-size: 18px;">
                                            <?php echo $center['current_load']; ?> tons
                                        </p>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <?php if ($center['status'] == 'active'): ?>
                                        <a href="?action=deactivate&id=<?php echo $center['id']; ?>" 
                                           class="btn btn-warning btn-sm"
                                           onclick="return confirm('Deactivate this center?')">
                                            <i class="fas fa-pause"></i> Deactivate
                                        </a>
                                    <?php else: ?>
                                        <a href="?action=activate&id=<?php echo $center['id']; ?>" 
                                           class="btn btn-success btn-sm"
                                           onclick="return confirm('Activate this center?')">
                                            <i class="fas fa-play"></i> Activate
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="?action=delete&id=<?php echo $center['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this center permanently?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-building"></i>
                        <h3>No Recycling Centers</h3>
                        <p>Add your first recycling center using the form above</p>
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
            const form = document.getElementById('centerForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        // Phone validation
        document.getElementById('contact_phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>