# 🚀 Smart Waste Management System - Complete Project Structure

## 📁 Step 1: Create This Folder Structure in VS Code

```
waste_management/
│
├── config/
│   └── database.php          (Database connection)
│
├── assets/
│   ├── css/
│   │   ├── style.css         (Main styles)
│   │   └── dashboard.css     (Dashboard specific styles)
│   │
│   ├── js/
│   │   ├── main.js           (Common JS functions)
│   │   └── dashboard.js      (Dashboard JS)
│   │
│   └── images/
│       └── uploads/          (User uploaded images)
│
├── admin/
│   ├── index.php             (Admin Dashboard)
│   ├── manage_users.php      (Manage Citizens)
│   ├── manage_collectors.php (Manage Collectors)
│   ├── manage_requests.php   (Manage Pickup Requests)
│   ├── reports.php           (View Reports)
│   └── announcements.php     (Manage Announcements)
│
├── citizen/
│   ├── index.php             (Citizen Dashboard)
│   ├── request_pickup.php    (Request New Pickup)
│   ├── track_pickup.php      (Track Status)
│   ├── history.php           (Collection History)
│   └── profile.php           (Edit Profile)
│
├── collector/
│   ├── index.php             (Collector Dashboard)
│   ├── view_tasks.php        (View Assigned Tasks)
│   ├── update_status.php     (Update Pickup Status)
│   └── routes.php            (View Route Map)
│
├── includes/
│   ├── header.php            (Common Header)
│   ├── footer.php            (Common Footer)
│   ├── navbar.php            (Navigation Bar)
│   └── functions.php         (Reusable PHP Functions)
│
├── auth/
│   ├── login.php             (Login Page)
│   ├── register.php          (Registration Page)
│   ├── logout.php            (Logout Script)
│   └── forgot_password.php   (Password Recovery)
│
├── database/
│   └── waste_management.sql  (Database Schema)
│
├── index.php                 (Landing Page - Home)
└── README.md                 (Project Documentation)
```

---

## 📝 Step 2: Create Files in VS Code

-- Create Database
CREATE DATABASE IF NOT EXISTS waste_management;
USE waste_management;

-- 1. Users Table (Citizens, Collectors, Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('citizen', 'collector', 'admin') DEFAULT 'citizen',
    address TEXT,
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    status ENUM('active', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Waste Pickup Requests Table
CREATE TABLE IF NOT EXISTS pickup_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    waste_type ENUM('plastic', 'food', 'e-waste', 'hazardous', 'general', 'recyclable') NOT NULL,
    quantity VARCHAR(50),
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    address TEXT NOT NULL,
    image VARCHAR(255),
    status ENUM('pending', 'scheduled', 'in_progress', 'completed', 'rejected') DEFAULT 'pending',
    assigned_to INT,
    priority ENUM('normal', 'urgent') DEFAULT 'normal',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- 3. Collector Assignments Table
CREATE TABLE IF NOT EXISTS assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    collector_id INT NOT NULL,
    assigned_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('assigned', 'accepted', 'rejected', 'completed') DEFAULT 'assigned',
    completion_date TIMESTAMP NULL,
    FOREIGN KEY (request_id) REFERENCES pickup_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (collector_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    collector_id INT,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES pickup_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (collector_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'online', 'card') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES pickup_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Complaints Table
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    request_id INT,
    subject VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved', 'closed') DEFAULT 'open',
    assigned_to INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES pickup_requests(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- 7. Announcements Table
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('info', 'warning', 'event', 'urgent') DEFAULT 'info',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- 8. Recycling Centers Table
CREATE TABLE IF NOT EXISTS recycling_centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location TEXT NOT NULL,
    contact_phone VARCHAR(15),
    contact_email VARCHAR(100),
    capacity INT,
    current_load INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 9. Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO users (full_name, email, phone, password, role) 
VALUES ('Admin', 'admin@ecotrack.com', '9876543210', MD5('admin123'), 'admin')
ON DUPLICATE KEY UPDATE email = email;

-- Insert Sample Collectors
INSERT INTO users (full_name, email, phone, password, role, address) 
VALUES 
('Rajesh Kumar', 'rajesh@ecotrack.com', '9876543211', MD5('collector123'), 'collector', 'Area 1, City'),
('Priya Sharma', 'priya@ecotrack.com', '9876543212', MD5('collector123'), 'collector', 'Area 2, City')
ON DUPLICATE KEY UPDATE email = email;

-- Insert Sample Citizens
INSERT INTO users (full_name, email, phone, password, role, address) 
VALUES 
('John Doe', 'john@example.com', '9876543213', MD5('user123'), 'citizen', '123 Main St'),
('Jane Smith', 'jane@example.com', '9876543214', MD5('user123'), 'citizen', '456 Park Ave')
ON DUPLICATE KEY UPDATE email = email;
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="nav-buttons">
            <a href="auth/login.php" class="btn btn-outline">Login</a>
            <a href="auth/register.php" class="btn btn-primary">Get Started</a>
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Smart Waste Management for Smart Cities</h1>
            <p>Transform your city's waste collection with our intelligent tracking system. Real-time monitoring, optimized routes, and eco-friendly solutions.</p>
            <div class="hero-buttons">
                <a href="auth/register.php" class="btn btn-primary">Join Now</a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                <circle cx="250" cy="250" r="200" fill="rgba(74, 222, 128, 0.2)"/>
                <circle cx="250" cy="250" r="150" fill="rgba(74, 222, 128, 0.3)"/>
                <circle cx="250" cy="250" r="100" fill="rgba(74, 222, 128, 0.4)"/>
                <path d="M250,150 L250,350 M150,250 L350,250" stroke="#fff" stroke-width="8"/>
                <circle cx="250" cy="250" r="30" fill="#4ade80"/>
            </svg>
        </div>
    </section>

    <section class="features" id="features">
        <h2 class="section-title">Why Choose EcoTrack?</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>Smart Route Optimization</h3>
                <p>AI-powered route planning reduces fuel consumption by 40%.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bell"></i></div>
                <h3>Real-Time Notifications</h3>
                <p>Instant alerts on pickup schedules and status changes.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-recycle"></i></div>
                <h3>Recycling Tracking</h3>
                <p>Monitor environmental impact and earn rewards.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Advanced Analytics</h3>
                <p>Data-driven insights for better decisions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Mobile Friendly</h3>
                <p>Access anywhere with responsive design.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Secure & Reliable</h3>
                <p>Enterprise-grade security for your data.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 EcoTrack. All rights reserved.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
```

---

## 💾 **What You Need to Do Now:**

1. **Create the folder structure** in VS Code
2. **Copy the SQL** from `waste_management.sql` and run it in phpMyAdmin
3. **Create `config/database.php`** and paste the connection code
4. **Create `index.php`** and paste the landing page code
5. **Next, I'll give you:**
   - CSS file (`assets/css/style.css`)
   - Login/Register pages
   - Dashboard files for all roles

**Reply "CSS NEXT" and I'll give you the complete CSS file!** 🔥