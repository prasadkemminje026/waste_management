<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('admin');

$success = '';
$error = '';

// Handle Assign Collector
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_collector'])) {
    $request_id = intval($_POST['request_id']);
    $collector_id = intval($_POST['collector_id']);
    
    $query = "UPDATE pickup_requests SET assigned_to = $collector_id, status = 'scheduled' WHERE id = $request_id";
    if (mysqli_query($conn, $query)) {
        // Create notification for collector
        $notif_query = "INSERT INTO notifications (user_id, title, message, type) 
                       VALUES ($collector_id, 'New Pickup Assigned', 'You have been assigned a new pickup request.', 'info')";
        mysqli_query($conn, $notif_query);
        
        $success = "Collector assigned successfully!";
    } else {
        $error = "Failed to assign collector!";
    }
}

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $request_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'reject') {
        $query = "UPDATE pickup_requests SET status = 'rejected' WHERE id = $request_id";
        if (mysqli_query($conn, $query)) {
            $success = "Request rejected!";
        }
    } elseif ($action == 'complete') {
        $query = "UPDATE pickup_requests SET status = 'completed' WHERE id = $request_id";
        if (mysqli_query($conn, $query)) {
            $success = "Request marked as completed!";
        }
    } elseif ($action == 'delete') {
        $query = "DELETE FROM pickup_requests WHERE id = $request_id";
        if (mysqli_query($conn, $query)) {
            $success = "Request deleted!";
        }
    }
}

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$waste_type_filter = isset($_GET['waste_type']) ? mysqli_real_escape_string($conn, $_GET['waste_type']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Get all pickup requests
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, u.email,
          c.full_name as collector_name
          FROM pickup_requests pr
          LEFT JOIN users u ON pr.user_id = u.id
          LEFT JOIN users c ON pr.assigned_to = c.id
          WHERE 1=1";

if (!empty($status_filter)) {
    $query .= " AND pr.status = '$status_filter'";
}

if (!empty($waste_type_filter)) {
    $query .= " AND pr.waste_type = '$waste_type_filter'";
}

if (!empty($search)) {
    $query .= " AND (u.full_name LIKE '%$search%' OR u.phone LIKE '%$search%' OR pr.id LIKE '%$search%')";
}

$query .= " ORDER BY pr.created_at DESC";
$requests_result = mysqli_query($conn, $query);

// Get active collectors for assignment
$collectors_query = "SELECT id, full_name FROM users WHERE role = 'collector' AND status = 'active'";
$collectors_result = mysqli_query($conn, $collectors_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .modal-close {
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: rgba(255, 255, 255, 0.1);
        }
    </style>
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
                    <li><a href="manage_requests.php" class="active"><i class="fas fa-tasks"></i><span>Pickup Requests</span></a></li>
                    <li><a href="complaints.php"><i class="fas fa-exclamation-triangle"></i><span>Complaints</span></a></li>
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
                    <h1>Manage Pickup Requests</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">View and manage all waste collection requests</p>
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

            <!-- Filters -->
            <div class="content-card">
                <form method="GET" action="">
                    <div class="form-row">
                        <div class="search-bar" style="max-width: 100%;">
                            <i class="fas fa-search"></i>
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Search by citizen name, phone or request ID..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="in_progress" <?php echo $status_filter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>
                        <div>
                            <select name="waste_type" class="form-control">
                                <option value="">All Waste Types</option>
                                <option value="plastic" <?php echo $waste_type_filter == 'plastic' ? 'selected' : ''; ?>>Plastic</option>
                                <option value="food" <?php echo $waste_type_filter == 'food' ? 'selected' : ''; ?>>Food</option>
                                <option value="e-waste" <?php echo $waste_type_filter == 'e-waste' ? 'selected' : ''; ?>>E-Waste</option>
                                <option value="hazardous" <?php echo $waste_type_filter == 'hazardous' ? 'selected' : ''; ?>>Hazardous</option>
                                <option value="general" <?php echo $waste_type_filter == 'general' ? 'selected' : ''; ?>>General</option>
                                <option value="recyclable" <?php echo $waste_type_filter == 'recyclable' ? 'selected' : ''; ?>>Recyclable</option>
                            </select>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="manage_requests.php" class="btn btn-outline">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Requests Table -->
            <div class="content-card">
                <div class="card-header">
                    <h3>Pickup Requests (<?php echo mysqli_num_rows($requests_result); ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Citizen</th>
                                <th>Phone</th>
                                <th>Waste Type</th>
                                <th>Quantity</th>
                                <th>Pickup Date</th>
                                <th>Status</th>
                                <th>Collector</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($requests_result) > 0): ?>
                                <?php while ($request = mysqli_fetch_assoc($requests_result)): ?>
                                    <tr>
                                        <td>#<?php echo $request['id']; ?></td>
                                        <td><?php echo htmlspecialchars($request['citizen_name']); ?></td>
                                        <td><?php echo htmlspecialchars($request['phone']); ?></td>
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
                                            <div class="action-buttons">
                                                <?php if ($request['status'] == 'pending'): ?>
                                                    <button onclick="openAssignModal(<?php echo $request['id']; ?>)" 
                                                            class="btn btn-success btn-icon" 
                                                            title="Assign Collector">
                                                        <i class="fas fa-user-plus"></i>
                                                    </button>
                                                    <a href="?action=reject&id=<?php echo $request['id']; ?>" 
                                                       class="btn btn-danger btn-icon"
                                                       title="Reject Request"
                                                       onclick="return confirm('Are you sure you want to reject this request?')">
                                                        <i class="fas fa-times"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if ($request['status'] == 'in_progress'): ?>
                                                    <a href="?action=complete&id=<?php echo $request['id']; ?>" 
                                                       class="btn btn-success btn-icon"
                                                       title="Mark as Completed"
                                                       onclick="return confirm('Mark this request as completed?')">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="?action=delete&id=<?php echo $request['id']; ?>" 
                                                   class="btn btn-danger btn-icon"
                                                   title="Delete"
                                                   onclick="return confirm('Delete this request permanently?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        <h3>No requests found</h3>
                                        <p>Try adjusting your filters</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Assign Collector Modal -->
    <div id="assignModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Assign Collector</h3>
                <button class="modal-close" onclick="closeAssignModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="request_id" id="modal_request_id">
                
                <div class="form-group">
                    <label for="collector_id">Select Collector</label>
                    <select name="collector_id" id="collector_id" class="form-control" required>
                        <option value="">Choose a collector...</option>
                        <?php 
                        mysqli_data_seek($collectors_result, 0);
                        while ($collector = mysqli_fetch_assoc($collectors_result)): 
                        ?>
                            <option value="<?php echo $collector['id']; ?>">
                                <?php echo htmlspecialchars($collector['full_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" name="assign_collector" class="btn btn-primary">
                        <i class="fas fa-check"></i> Assign
                    </button>
                    <button type="button" onclick="closeAssignModal()" class="btn btn-outline">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function openAssignModal(requestId) {
            document.getElementById('modal_request_id').value = requestId;
            document.getElementById('assignModal').classList.add('active');
        }

        function closeAssignModal() {
            document.getElementById('assignModal').classList.remove('active');
        }

        // Close modal on outside click
        document.getElementById('assignModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAssignModal();
            }
        });
    </script>
</body>
</html>