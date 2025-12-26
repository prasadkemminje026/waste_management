<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('citizen');

$success = '';
$error = '';

// Handle Feedback Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {
    $request_id = intval($_POST['request_id']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, trim($_POST['comment']));
    
    // Get collector ID from request
    $query = "SELECT assigned_to FROM pickup_requests WHERE id = $request_id AND user_id = $user_id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $request_data = mysqli_fetch_assoc($result);
        $collector_id = $request_data['assigned_to'];
        
        // Check if feedback already exists
        $check_query = "SELECT id FROM feedback WHERE request_id = $request_id AND user_id = $user_id";
        if (mysqli_num_rows(mysqli_query($conn, $check_query)) > 0) {
            $error = "You have already submitted feedback for this request!";
        } else {
            $insert_query = "INSERT INTO feedback (request_id, user_id, collector_id, rating, comment) 
                           VALUES ($request_id, $user_id, $collector_id, $rating, '$comment')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = "Feedback submitted successfully! Thank you for your input.";
            } else {
                $error = "Failed to submit feedback!";
            }
        }
    } else {
        $error = "Invalid request!";
    }
}

// Get completed requests without feedback
$query = "SELECT pr.*, c.full_name as collector_name
          FROM pickup_requests pr
          LEFT JOIN users c ON pr.assigned_to = c.id
          LEFT JOIN feedback f ON pr.id = f.request_id AND f.user_id = $user_id
          WHERE pr.user_id = $user_id 
          AND pr.status = 'completed'
          AND f.id IS NULL
          AND pr.assigned_to IS NOT NULL
          ORDER BY pr.updated_at DESC
          LIMIT 5";
$pending_feedback = mysqli_query($conn, $query);

// Get submitted feedback
$query = "SELECT f.*, pr.id as request_id, pr.waste_type, pr.pickup_date,
          c.full_name as collector_name
          FROM feedback f
          JOIN pickup_requests pr ON f.request_id = pr.id
          LEFT JOIN users c ON f.collector_id = c.id
          WHERE f.user_id = $user_id
          ORDER BY f.created_at DESC";
$submitted_feedback = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .rating-stars {
            display: flex;
            gap: 10px;
            font-size: 32px;
            margin: 20px 0;
        }
        
        .rating-stars i {
            cursor: pointer;
            color: rgba(255, 255, 255, 0.3);
            transition: all 0.2s ease;
        }
        
        .rating-stars i:hover,
        .rating-stars i.active {
            color: #fbbf24;
            transform: scale(1.2);
        }
        
        .feedback-card {
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 4px solid #4ade80;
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
                    <li><a href="request_pickup.php"><i class="fas fa-plus-circle"></i><span>Request Pickup</span></a></li>
                    <li><a href="track_pickup.php"><i class="fas fa-map-marker-alt"></i><span>Track Pickups</span></a></li>
                    <li><a href="history.php"><i class="fas fa-history"></i><span>History</span></a></li>
                    <li><a href="profile.php"><i class="fas fa-user-circle"></i><span>My Profile</span></a></li>
                    <li><a href="feedback.php" class="active"><i class="fas fa-star"></i><span>Feedback</span></a></li>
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
                    <h1>Feedback & Ratings</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Share your experience and help us improve</p>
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
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Pending Feedback -->
            <div class="content-card">
                <div class="card-header">
                    <h3><i class="fas fa-comment-dots"></i> Pending Feedback</h3>
                    <span style="color: rgba(255,255,255,0.6);">
                        <?php echo mysqli_num_rows($pending_feedback); ?> pickup(s)
                    </span>
                </div>

                <?php if (mysqli_num_rows($pending_feedback) > 0): ?>
                    <?php while ($request = mysqli_fetch_assoc($pending_feedback)): ?>
                        <div class="feedback-card">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                                <div>
                                    <h4 style="margin: 0; color: #fff; font-size: 18px;">
                                        Request #<?php echo $request['id']; ?>
                                    </h4>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.6);">
                                        <?php echo ucfirst($request['waste_type']); ?> Waste
                                    </p>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.5); font-size: 14px;">
                                        Collector: <?php echo htmlspecialchars($request['collector_name']); ?>
                                    </p>
                                </div>
                                <span class="badge badge-completed">Completed</span>
                            </div>

                            <form method="POST" action="" style="background: rgba(255,255,255,0.03); padding: 20px; border-radius: 12px;">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                
                                <div class="form-group">
                                    <label>Rate Your Experience *</label>
                                    <div class="rating-stars" id="rating-<?php echo $request['id']; ?>">
                                        <i class="fas fa-star" data-rating="1"></i>
                                        <i class="fas fa-star" data-rating="2"></i>
                                        <i class="fas fa-star" data-rating="3"></i>
                                        <i class="fas fa-star" data-rating="4"></i>
                                        <i class="fas fa-star" data-rating="5"></i>
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input-<?php echo $request['id']; ?>" required>
                                    <small style="color: rgba(255,255,255,0.6);">Click on stars to rate</small>
                                </div>

                                <div class="form-group">
                                    <label for="comment-<?php echo $request['id']; ?>">Your Feedback (Optional)</label>
                                    <textarea name="comment" 
                                              id="comment-<?php echo $request['id']; ?>" 
                                              class="form-control" 
                                              rows="4" 
                                              placeholder="Share your experience with the collector..."></textarea>
                                </div>

                                <button type="submit" name="submit_feedback" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Submit Feedback
                                </button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state" style="padding: 50px 20px;">
                        <i class="fas fa-check-circle"></i>
                        <h3>No Pending Feedback</h3>
                        <p>You're all caught up! New completed pickups will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Submitted Feedback -->
            <div class="content-card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Your Feedback History</h3>
                </div>

                <?php if (mysqli_num_rows($submitted_feedback) > 0): ?>
                    <?php while ($feedback = mysqli_fetch_assoc($submitted_feedback)): ?>
                        <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 15px; border-left: 3px solid #4ade80;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                <div>
                                    <h5 style="margin: 0; color: #fff; font-size: 16px;">
                                        Request #<?php echo $feedback['request_id']; ?> - <?php echo ucfirst($feedback['waste_type']); ?>
                                    </h5>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 14px;">
                                        Collector: <?php echo htmlspecialchars($feedback['collector_name']); ?>
                                    </p>
                                    <p style="margin: 5px 0; color: rgba(255,255,255,0.5); font-size: 13px;">
                                        <i class="fas fa-calendar"></i> 
                                        <?php echo date('M d, Y', strtotime($feedback['created_at'])); ?>
                                    </p>
                                </div>
                                <div style="display: flex; gap: 5px; font-size: 18px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star" style="color: <?php echo $i <= $feedback['rating'] ? '#fbbf24' : 'rgba(255,255,255,0.2)'; ?>;"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <?php if ($feedback['comment']): ?>
                                <div style="padding: 15px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                                    <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.6;">
                                        "<?php echo htmlspecialchars($feedback['comment']); ?>"
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state" style="padding: 50px 20px;">
                        <i class="fas fa-comment-slash"></i>
                        <h3>No Feedback Submitted Yet</h3>
                        <p>Complete pickups will appear above for you to rate</p>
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

        // Rating System
        document.querySelectorAll('.rating-stars').forEach(container => {
            const stars = container.querySelectorAll('i');
            const requestId = container.id.split('-')[1];
            const hiddenInput = document.getElementById('rating-input-' + requestId);
            
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    hiddenInput.value = rating;
                    
                    // Update star colors
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
                
                star.addEventListener('mouseenter', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.style.color = '#fbbf24';
                        } else {
                            s.style.color = 'rgba(255, 255, 255, 0.3)';
                        }
                    });
                });
            });
            
            container.addEventListener('mouseleave', function() {
                const currentRating = parseInt(hiddenInput.value) || 0;
                stars.forEach((s, index) => {
                    if (index < currentRating) {
                        s.style.color = '#fbbf24';
                    } else {
                        s.style.color = 'rgba(255, 255, 255, 0.3)';
                    }
                });
            });
        });

        // Form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const ratingInput = this.querySelector('input[name="rating"]');
                if (ratingInput && !ratingInput.value) {
                    e.preventDefault();
                    showAlert('Please select a rating!', 'danger');
                }
            });
        });
    </script>
</body>
</html>