<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('citizen');

$success = '';
$error = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $waste_type = mysqli_real_escape_string($conn, $_POST['waste_type']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $pickup_date = mysqli_real_escape_string($conn, $_POST['pickup_date']);
    $pickup_time = mysqli_real_escape_string($conn, $_POST['pickup_time']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes']));
    
    // Handle Image Upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $new_filename = 'pickup_' . $user_id . '_' . time() . '.' . $filetype;
            $upload_path = '../assets/images/uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    // Insert Request
    $query = "INSERT INTO pickup_requests (user_id, waste_type, quantity, pickup_date, pickup_time, address, priority, notes, image, status) 
              VALUES ($user_id, '$waste_type', '$quantity', '$pickup_date', '$pickup_time', '$address', '$priority', '$notes', '$image', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        $request_id = mysqli_insert_id($conn);
        
        // Create notification for admin
        $notif_query = "INSERT INTO notifications (user_id, title, message, type) 
                       SELECT id, 'New Pickup Request', 'A new pickup request #$request_id has been submitted.', 'info'
                       FROM users WHERE role = 'admin'";
        mysqli_query($conn, $notif_query);
        
        $success = "Pickup request submitted successfully! Request ID: #$request_id";
    } else {
        $error = "Failed to submit request. Please try again.";
    }
}

// Get user address for default
$user_query = "SELECT address FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$default_address = $user_data['address'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Pickup - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .image-preview {
            width: 200px;
            height: 200px;
            border: 2px dashed rgba(255,255,255,0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            overflow: hidden;
            background: rgba(255,255,255,0.05);
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .image-preview i {
            font-size: 48px;
            color: rgba(255,255,255,0.3);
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
                    <li><a href="index.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
                    <li><a href="request_pickup.php" class="active"><i class="fas fa-plus-circle"></i><span>Request Pickup</span></a></li>
                    <li><a href="track_pickup.php"><i class="fas fa-map-marker-alt"></i><span>Track Pickups</span></a></li>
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
                    <h1>Request Waste Pickup</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Schedule a waste collection at your convenience</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Citizen</p>
                    </div>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    <a href="track_pickup.php" style="color: #fff; text-decoration: underline; margin-left: 10px;">View Status</a>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="card-header">
                    <h3>Pickup Request Form</h3>
                    <span style="color: rgba(255,255,255,0.6); font-size: 14px;">
                        <i class="fas fa-info-circle"></i> Fill in the details below
                    </span>
                </div>

                <form method="POST" action="" enctype="multipart/form-data" id="requestForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="waste_type">
                                <i class="fas fa-trash-alt"></i> Waste Type *
                            </label>
                            <select name="waste_type" id="waste_type" class="form-control" required>
                                <option value="">Select waste type...</option>
                                <option value="plastic">♻️ Plastic</option>
                                <option value="food">🍎 Food Waste</option>
                                <option value="e-waste">💻 E-Waste (Electronics)</option>
                                <option value="hazardous">⚠️ Hazardous Waste</option>
                                <option value="general">🗑️ General Waste</option>
                                <option value="recyclable">♻️ Recyclable Materials</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="quantity">
                                <i class="fas fa-weight"></i> Approximate Quantity *
                            </label>
                            <input type="text" 
                                   name="quantity" 
                                   id="quantity" 
                                   class="form-control" 
                                   placeholder="e.g., 2 bags, 10 kg, Small"
                                   required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pickup_date">
                                <i class="fas fa-calendar"></i> Pickup Date *
                            </label>
                            <input type="date" 
                                   name="pickup_date" 
                                   id="pickup_date" 
                                   class="form-control"
                                   min="<?php echo date('Y-m-d'); ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="pickup_time">
                                <i class="fas fa-clock"></i> Preferred Time *
                            </label>
                            <input type="time" 
                                   name="pickup_time" 
                                   id="pickup_time" 
                                   class="form-control"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="priority">
                                <i class="fas fa-flag"></i> Priority
                            </label>
                            <select name="priority" id="priority" class="form-control">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">
                            <i class="fas fa-map-marker-alt"></i> Pickup Address *
                        </label>
                        <textarea name="address" 
                                  id="address" 
                                  class="form-control" 
                                  rows="3" 
                                  placeholder="Enter complete address with landmarks"
                                  required><?php echo htmlspecialchars($default_address); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="notes">
                            <i class="fas fa-sticky-note"></i> Additional Notes (Optional)
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  class="form-control" 
                                  rows="3" 
                                  placeholder="Any special instructions or details..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">
                            <i class="fas fa-camera"></i> Upload Image (Optional)
                        </label>
                        <input type="file" 
                               name="image" 
                               id="image" 
                               class="form-control"
                               accept="image/*"
                               onchange="previewImage(this, 'preview')">
                        <small style="color: rgba(255,255,255,0.6); font-size: 12px; display: block; margin-top: 5px;">
                            Optional: Upload a photo of the waste for better assessment
                        </small>
                        <div class="image-preview" id="previewContainer" style="display: none;">
                            <img id="preview" src="" alt="Preview">
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                        <a href="index.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Info Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
                <div class="content-card" style="background: rgba(74, 222, 128, 0.1); border: 1px solid rgba(74, 222, 128, 0.3);">
                    <h4 style="color: #4ade80; margin-bottom: 10px;">
                        <i class="fas fa-info-circle"></i> How It Works
                    </h4>
                    <ol style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.8; padding-left: 20px;">
                        <li>Fill in the pickup request form</li>
                        <li>Admin reviews and assigns a collector</li>
                        <li>Collector contacts you and picks up waste</li>
                        <li>Track status in real-time</li>
                        <li>Receive confirmation once completed</li>
                    </ol>
                </div>

                <div class="content-card" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3);">
                    <h4 style="color: #3b82f6; margin-bottom: 10px;">
                        <i class="fas fa-clock"></i> Response Time
                    </h4>
                    <p style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
                        <strong>Normal Priority:</strong> 24-48 hours<br>
                        <strong>Urgent Priority:</strong> 4-12 hours<br><br>
                        You'll receive notifications at each step of the process.
                    </p>
                </div>

                <div class="content-card" style="background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.3);">
                    <h4 style="color: #fbbf24; margin-bottom: 10px;">
                        <i class="fas fa-lightbulb"></i> Tips
                    </h4>
                    <ul style="color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.8; padding-left: 20px;">
                        <li>Segregate waste before pickup</li>
                        <li>Keep waste bags sealed</li>
                        <li>Provide accurate quantity</li>
                        <li>Be available at pickup time</li>
                        <li>Upload clear photos if needed</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Image Preview
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                const previewContainer = document.getElementById('previewContainer');
                const preview = document.getElementById(previewId);
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'flex';
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Form Validation
        document.getElementById('requestForm').addEventListener('submit', function(e) {
            const wasteType = document.getElementById('waste_type').value;
            const quantity = document.getElementById('quantity').value.trim();
            const pickupDate = document.getElementById('pickup_date').value;
            const pickupTime = document.getElementById('pickup_time').value;
            const address = document.getElementById('address').value.trim();
            
            if (!wasteType || !quantity || !pickupDate || !pickupTime || !address) {
                e.preventDefault();
                showAlert('Please fill in all required fields!', 'danger');
                return false;
            }
            
            // Check if date is not in the past
            const selectedDate = new Date(pickupDate);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                e.preventDefault();
                showAlert('Pickup date cannot be in the past!', 'danger');
                return false;
            }
        });

        // Set minimum date to today
        document.getElementById('pickup_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>