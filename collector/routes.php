<?php
require_once '../includes/session_check.php';
require_once '../config/database.php';
checkRole('collector');

// Get today's tasks for route optimization
$query = "SELECT pr.*, u.full_name as citizen_name, u.phone, u.address as full_address
          FROM pickup_requests pr
          JOIN users u ON pr.user_id = u.id
          WHERE pr.assigned_to = $user_id 
          AND pr.pickup_date = CURDATE()
          AND pr.status IN ('scheduled', 'in_progress')
          ORDER BY pr.pickup_time ASC";
$route_tasks = mysqli_query($conn, $query);

// Convert to JSON for JavaScript
$locations = [];
while ($task = mysqli_fetch_assoc($route_tasks)) {
    $locations[] = [
        'id' => $task['id'],
        'name' => $task['citizen_name'],
        'address' => $task['full_address'],
        'waste_type' => $task['waste_type'],
        'time' => date('h:i A', strtotime($task['pickup_time'])),
        'status' => $task['status']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Route Map - EcoTrack</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        #map {
            width: 100%;
            height: 600px;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .location-card {
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 3px solid #4ade80;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .location-card:hover {
            background: rgba(255,255,255,0.08);
            transform: translateX(5px);
        }
        
        .location-card.active {
            background: rgba(74, 222, 128, 0.2);
            border-left-color: #4ade80;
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
                    <li><a href="view_tasks.php"><i class="fas fa-tasks"></i><span>My Tasks</span></a></li>
                    <li><a href="routes.php" class="active"><i class="fas fa-map-marked-alt"></i><span>Route Map</span></a></li>
                    <li><a href="history.php"><i class="fas fa-history"></i><span>History</span></a></li>
                    <li><a href="profile.php"><i class="fas fa-user-circle"></i><span>My Profile</span></a></li>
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
                    <h1>Route Map</h1>
                    <p style="margin: 0; color: rgba(255,255,255,0.7);">Optimize your collection route for today</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar"><?php echo getUserInitials($user_name); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <p>Waste Collector</p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                <!-- Map Container -->
                <div class="content-card">
                    <div class="card-header">
                        <h3><i class="fas fa-map"></i> Today's Route</h3>
                        <span style="color: rgba(255,255,255,0.6); font-size: 14px;">
                            <?php echo count($locations); ?> location(s)
                        </span>
                    </div>

                    <?php if (count($locations) > 0): ?>
                        <div id="map" style="background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; position: relative;">
                            <!-- Placeholder Map -->
                            <div style="text-align: center; padding: 40px;">
                                <i class="fas fa-map-marked-alt" style="font-size: 64px; color: rgba(255,255,255,0.2); margin-bottom: 20px;"></i>
                                <h3 style="color: rgba(255,255,255,0.7); margin-bottom: 10px;">Interactive Map</h3>
                                <p style="color: rgba(255,255,255,0.5); font-size: 14px; max-width: 400px; margin: 0 auto;">
                                    To enable Google Maps, add your API key in the script below. This will show your optimized route with turn-by-turn directions.
                                </p>
                            </div>

                            <!-- Map Icons Overlay -->
                            <?php 
                            $positions = [
                                ['top' => '20%', 'left' => '30%'],
                                ['top' => '40%', 'left' => '60%'],
                                ['top' => '60%', 'left' => '25%'],
                                ['top' => '70%', 'left' => '70%']
                            ];
                            foreach ($locations as $index => $loc): 
                                if ($index < 4):
                            ?>
                                <div style="position: absolute; top: <?php echo $positions[$index]['top']; ?>; left: <?php echo $positions[$index]['left']; ?>; transform: translate(-50%, -50%);">
                                    <div style="background: linear-gradient(135deg, #4ade80, #22c55e); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: bold; box-shadow: 0 4px 20px rgba(74, 222, 128, 0.5); border: 3px solid rgba(255,255,255,0.3);">
                                        <?php echo $index + 1; ?>
                                    </div>
                                </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>

                        <div style="margin-top: 20px; padding: 20px; background: rgba(59, 130, 246, 0.1); border-radius: 12px; border: 1px solid rgba(59, 130, 246, 0.3);">
                            <h4 style="margin: 0 0 15px 0; color: #3b82f6;">
                                <i class="fas fa-info-circle"></i> Google Maps Integration
                            </h4>
                            <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.6;">
                                To enable the interactive map with real-time directions:
                            </p>
                            <ol style="color: rgba(255,255,255,0.7); font-size: 14px; line-height: 1.8; margin: 10px 0 0 20px;">
                                <li>Get a Google Maps API key from <a href="https://console.cloud.google.com/google/maps-apis/" target="_blank" style="color: #3b82f6;">Google Cloud Console</a></li>
                                <li>Replace <code style="background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 4px;">YOUR_API_KEY</code> in the script below</li>
                                <li>Uncomment the Google Maps script tag</li>
                            </ol>
                        </div>
                    <?php else: ?>
                        <div class="empty-state" style="padding: 60px 20px;">
                            <i class="fas fa-map"></i>
                            <h3>No Routes for Today</h3>
                            <p>You don't have any scheduled pickups for today</p>
                            <a href="view_tasks.php" class="btn btn-primary" style="margin-top: 20px;">
                                <i class="fas fa-tasks"></i> View All Tasks
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Location List -->
                <div class="content-card">
                    <div class="card-header">
                        <h3>Pickup Locations</h3>
                    </div>

                    <?php if (count($locations) > 0): ?>
                        <div style="max-height: 650px; overflow-y: auto;">
                            <?php 
                            mysqli_data_seek($route_tasks, 0);
                            $index = 1;
                            while ($task = mysqli_fetch_assoc($route_tasks)): 
                            ?>
                                <div class="location-card" onclick="focusLocation(<?php echo $index; ?>)">
                                    <div style="display: flex; gap: 15px; align-items: start;">
                                        <div style="background: linear-gradient(135deg, #4ade80, #22c55e); width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: bold; flex-shrink: 0;">
                                            <?php echo $index; ?>
                                        </div>
                                        <div style="flex: 1; min-width: 0;">
                                            <h5 style="margin: 0; color: #fff; font-size: 15px;">
                                                <?php echo htmlspecialchars($task['citizen_name']); ?>
                                            </h5>
                                            <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                                <i class="fas fa-recycle" style="color: #4ade80;"></i>
                                                <?php echo ucfirst($task['waste_type']); ?>
                                            </p>
                                            <p style="margin: 5px 0; color: rgba(255,255,255,0.6); font-size: 13px;">
                                                <i class="fas fa-clock" style="color: #4ade80;"></i>
                                                <?php echo date('h:i A', strtotime($task['pickup_time'])); ?>
                                            </p>
                                            <p style="margin: 5px 0; color: rgba(255,255,255,0.5); font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                <i class="fas fa-map-marker-alt" style="color: #4ade80;"></i>
                                                <?php echo htmlspecialchars($task['full_address']); ?>
                                            </p>
                                            <div style="margin-top: 10px;">
                                                <a href="tel:<?php echo $task['phone']; ?>" 
                                                   class="btn btn-sm"
                                                   style="padding: 6px 12px; font-size: 12px; background: rgba(74, 222, 128, 0.2); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.3);">
                                                    <i class="fas fa-phone"></i> Call
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php $index++; ?>
                            <?php endwhile; ?>
                        </div>

                        <div style="margin-top: 20px; padding: 15px; background: rgba(74, 222, 128, 0.1); border-radius: 10px; border: 1px solid rgba(74, 222, 128, 0.3);">
                            <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 14px;">
                                <i class="fas fa-route" style="color: #4ade80;"></i>
                                <strong>Optimized Route:</strong> Locations are sorted by pickup time for efficient collection.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Route Stats -->
            <?php if (count($locations) > 0): ?>
                <div class="content-card" style="background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(34, 197, 94, 0.1)); border: 1px solid rgba(74, 222, 128, 0.3);">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; padding: 10px 0;">
                        <div style="text-align: center;">
                            <div style="font-size: 36px; font-weight: 800; color: #4ade80; margin-bottom: 5px;">
                                <?php echo count($locations); ?>
                            </div>
                            <p style="margin: 0; color: rgba(255,255,255,0.7);">Total Stops</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 36px; font-weight: 800; color: #3b82f6; margin-bottom: 5px;">
                                ~<?php echo ceil(count($locations) * 0.5); ?>h
                            </div>
                            <p style="margin: 0; color: rgba(255,255,255,0.7);">Est. Duration</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 36px; font-weight: 800; color: #fbbf24; margin-bottom: 5px;">
                                <?php echo date('h:i A'); ?>
                            </div>
                            <p style="margin: 0; color: rgba(255,255,255,0.7);">Current Time</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Google Maps API (Uncomment and add your API key) -->
    <!--
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
    <script>
        const locations = <?php echo json_encode($locations); ?>;
        
        function initMap() {
            // Initialize map centered on first location
            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: {lat: 12.9716, lng: 77.5946}, // Bangalore coordinates
                styles: [
                    {elementType: 'geometry', stylers: [{color: '#242f3e'}]},
                    {elementType: 'labels.text.stroke', stylers: [{color: '#242f3e'}]},
                    {elementType: 'labels.text.fill', stylers: [{color: '#746855'}]}
                ]
            });
            
            // Add markers for each location
            locations.forEach((location, index) => {
                // In production, use Geocoding API to convert address to coordinates
                const marker = new google.maps.Marker({
                    position: {lat: 12.9716 + (index * 0.01), lng: 77.5946 + (index * 0.01)},
                    map: map,
                    label: (index + 1).toString(),
                    title: location.name
                });
                
                const infowindow = new google.maps.InfoWindow({
                    content: `
                        <div style="color: #000;">
                            <h4>${location.name}</h4>
                            <p><strong>Time:</strong> ${location.time}</p>
                            <p><strong>Type:</strong> ${location.waste_type}</p>
                            <p><strong>Address:</strong> ${location.address}</p>
                        </div>
                    `
                });
                
                marker.addListener('click', () => {
                    infowindow.open(map, marker);
                });
            });
        }
        
        function focusLocation(index) {
            // Highlight selected location
            document.querySelectorAll('.location-card').forEach((card, i) => {
                card.classList.toggle('active', i === index - 1);
            });
        }
    </script>
    -->

    <script src="../assets/js/main.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function focusLocation(index) {
            document.querySelectorAll('.location-card').forEach((card, i) => {
                card.classList.toggle('active', i === index - 1);
            });
        }
    </script>
</body>
</html>