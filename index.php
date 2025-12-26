<?php
// Handle Contact Form Submission
$contact_success = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    require_once 'config/database.php';
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $contact_error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = "Invalid email format!";
    } else {
        // In production, send actual email or save to database
        $contact_success = "Thank you for contacting us! We'll get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Smart Waste Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav id="navbar">
        <div class="logo">
            <i class="fas fa-recycle"></i>
            <span>EcoTrack</span>
        </div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#login-section">Login</a></li>
            <li><a href="#about">About</a></li>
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
                <path d="M250,150 L250,350 M150,250 L350,250" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                <circle cx="250" cy="250" r="30" fill="#4ade80"/>
            </svg>
        </div>
    </section>

    <section class="features" id="features">
        <h2 class="section-title">Why Choose EcoTrack?</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Smart Route Optimization</h3>
                <p>AI-powered route planning reduces fuel consumption and collection time by up to 40%.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Real-Time Notifications</h3>
                <p>Stay updated with instant alerts on pickup schedules, status changes, and reminders.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h3>Recycling Tracking</h3>
                <p>Monitor your environmental impact and earn rewards for consistent recycling habits.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Advanced Analytics</h3>
                <p>Comprehensive reports and insights for data-driven waste management decisions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Mobile Friendly</h3>
                <p>Access from anywhere with our responsive design optimized for all devices.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure & Reliable</h3>
                <p>Enterprise-grade security ensuring your data is always protected and private.</p>
            </div>
        </div>
    </section>

    <section class="stats">
        <h2 class="section-title">Our Impact</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">200K+</div>
                <div class="stat-label">Waste Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Tons Recycled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Login Options Section -->
    <section class="features" style="background: rgba(0, 0, 0, 0.3);" id="login-section">
        <h2 class="section-title">Access Your Dashboard</h2>
        <p style="text-align: center; font-size: 18px; color: rgba(255,255,255,0.8); margin-bottom: 50px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Select your role to login and access your personalized dashboard
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto;">
            <!-- Citizen Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #4ade80, #22c55e);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(74, 222, 128, 0.4);">
                    <i class="fas fa-user" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Citizen Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Request waste pickup, track collections, view history, and manage your profile.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #4ade80; font-weight: 600; font-size: 14px;">john@example.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: user123</p>
                </div>

                <a href="auth/login.php?role=citizen" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-sign-in-alt"></i> Login as Citizen
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Don't have an account? <a href="auth/register.php" style="color: #4ade80; text-decoration: none; font-weight: 600;">Register here</a>
                </p>
            </div>

            <!-- Collector Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #fbbf24, #f59e0b);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-user-tie" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Collector Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    View assigned tasks, update pickup status, manage routes, and track performance.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #fbbf24; font-weight: 600; font-size: 14px;">rajesh@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: collector123</p>
                </div>

                <a href="auth/login.php?role=collector" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Collector
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Need collector access? <a href="#contact" style="color: #fbbf24; text-decoration: none; font-weight: 600;">Contact admin</a>
                </p>
            </div>

            <!-- Admin Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #667eea, #764ba2);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-user-shield" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Admin Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Manage users, assign collectors, view analytics, and control the entire system.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #667eea; font-weight: 600; font-size: 14px;">admin@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: admin123</p>
                </div>

                <a href="auth/login.php?role=admin" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Admin access only. <a href="#contact" style="color: #667eea; text-decoration: none; font-weight: 600;">Contact support</a>
                </p>
            </div>
        </div>

        <!-- Quick Access Info -->
        <div style="margin-top: 50px; padding: 30px; background: rgba(74, 222, 128, 0.1); border-radius: 15px; border: 1px solid rgba(74, 222, 128, 0.3); max-width: 900px; margin-left: auto; margin-right: auto;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-info-circle" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #4ade80; font-size: 18px;">First Time Here?</h4>
                    <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.6;">
                        Citizens can register for free! Use the demo credentials above to explore the system, or create your own account to start managing waste efficiently.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="features" id="about" style="background: rgba(0, 0, 0, 0.3);">
        <h2 class="section-title">About EcoTrack</h2>
        
        <div style="max-width: 900px; margin: 0 auto; text-align: center; margin-bottom: 60px;">
            <p style="font-size: 20px; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 30px;">
                EcoTrack is a revolutionary waste management platform designed to make cities cleaner, greener, and more sustainable. We connect citizens, waste collectors, and administrators in a seamless ecosystem.
            </p>
            <p style="font-size: 18px; line-height: 1.8; color: rgba(255,255,255,0.8);">
                Our mission is to transform waste management through technology, making it efficient, transparent, and environmentally friendly. Join us in creating a cleaner tomorrow!
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To create a world where waste management is smart, efficient, and sustainable for future generations.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>Empowering communities with innovative technology to manage waste effectively and protect our environment.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Our Values</h3>
                <p>Sustainability, Innovation, Transparency, and Community-driven solutions for a better tomorrow.</p>
            </div>
        </div>

        <div style="margin-top: 60px; padding: 40px; background: rgba(74, 222, 128, 0.1); border-radius: 20px; border: 1px solid rgba(74, 222, 128, 0.3);">
            <h3 style="text-align: center; font-size: 32px; margin-bottom: 30px;">How It Works</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">1</div>
                    <h4 style="margin-bottom: 10px;">Register</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Sign up as a citizen or collector</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">2</div>
                    <h4 style="margin-bottom: 10px;">Request Pickup</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Schedule waste collection easily</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">3</div>
                    <h4 style="margin-bottom: 10px;">Track Status</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Monitor collection in real-time</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">4</div>
                    <h4 style="margin-bottom: 10px;">Get Collected</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Waste collected efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="features" id="contact">
        <h2 class="section-title">Get In Touch</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; max-width: 1200px; margin: 0 auto;">
            <!-- Contact Info -->
            <div>
                <h3 style="font-size: 32px; margin-bottom: 20px;">Contact Information</h3>
                <p style="color: rgba(255,255,255,0.8); font-size: 18px; line-height: 1.8; margin-bottom: 40px;">
                    Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                </p>

                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Address</h4>
                            <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                                123 Green Street<br>
                                Eco City, EC 12345<br>
                                India
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-phone" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Phone</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                +91 98765 43210<br>
                                +91 98765 43211
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-envelope" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Email</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                info@ecotrack.com<br>
                                support@ecotrack.com
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-clock" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Working Hours</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div style="margin-top: 40px;">
                    <h4 style="margin-bottom: 20px; font-size: 18px;">Follow Us</h4>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 40px;">
                <h3 style="font-size: 28px; margin-bottom: 20px;">Send Us a Message</h3>

                <?php if ($contact_success): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo $contact_success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($contact_error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $contact_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="#contact">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="What's this about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" placeholder="Your message here..." required></textarea>
                    </div>

                    <button type="submit" name="send_message" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer style="padding: 60px 100px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <div class="logo" style="margin-bottom: 20px; font-size: 24px;">
                    <i class="fas fa-recycle"></i>
                    <span>EcoTrack</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                    Making cities cleaner and greener through smart waste management technology.
                </p>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="#home" style="color: rgba(255,255,255,0.7); text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="#features" style="color: rgba(255,255,255,0.7); text-decoration: none;">Features</a></li>
                    <li style="margin-bottom: 10px;"><a href="#about" style="color: rgba(255,255,255,0.7); text-decoration: none;">About Us</a></li>
                    <li style="margin-bottom: 10px;"><a href="#contact" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Services</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Waste Collection</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Recycling Services</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Route Optimization</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Analytics & Reports</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Get Started</h4>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">
                    Join EcoTrack today and be part of the green revolution!
                </p>
                <a href="auth/register.php" class="btn btn-primary" style="display: inline-block;">
                    <i class="fas fa-user-plus"></i> Sign Up Now
                </a>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; text-align: center;">
            <p style="color: rgba(255,255,255,0.7);">
                &copy; 2024 EcoTrack - Smart Waste Management System. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Feature card hover effects
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'rgba(74, 222, 128, 0.5)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
            });
        });
        document.querySelectorAll('a[href="#"]').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';
                this.style.transform = 'translateY(-5px)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.1)';
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php
// Handle Contact Form Submission
$contact_success = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    require_once 'config/database.php';
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $contact_error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = "Invalid email format!";
    } else {
        // In production, send actual email or save to database
        $contact_success = "Thank you for contacting us! We'll get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Smart Waste Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav id="navbar">
        <div class="logo">
            <i class="fas fa-recycle"></i>
            <span>EcoTrack</span>
        </div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#login-section">Login</a></li>
            <li><a href="#about">About</a></li>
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
                <path d="M250,150 L250,350 M150,250 L350,250" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                <circle cx="250" cy="250" r="30" fill="#4ade80"/>
            </svg>
        </div>
    </section>

    <section class="features" id="features">
        <h2 class="section-title">Why Choose EcoTrack?</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Smart Route Optimization</h3>
                <p>AI-powered route planning reduces fuel consumption and collection time by up to 40%.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Real-Time Notifications</h3>
                <p>Stay updated with instant alerts on pickup schedules, status changes, and reminders.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h3>Recycling Tracking</h3>
                <p>Monitor your environmental impact and earn rewards for consistent recycling habits.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Advanced Analytics</h3>
                <p>Comprehensive reports and insights for data-driven waste management decisions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Mobile Friendly</h3>
                <p>Access from anywhere with our responsive design optimized for all devices.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure & Reliable</h3>
                <p>Enterprise-grade security ensuring your data is always protected and private.</p>
            </div>
        </div>
    </section>

    <section class="stats">
        <h2 class="section-title">Our Impact</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">200K+</div>
                <div class="stat-label">Waste Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Tons Recycled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Login Options Section -->
    <section class="features" style="background: rgba(0, 0, 0, 0.3);" id="login-section">
        <h2 class="section-title">Access Your Dashboard</h2>
        <p style="text-align: center; font-size: 18px; color: rgba(255,255,255,0.8); margin-bottom: 50px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Select your role to login and access your personalized dashboard
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto;">
            <!-- Citizen Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #4ade80, #22c55e);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(74, 222, 128, 0.4);">
                    <i class="fas fa-user" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Citizen Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Request waste pickup, track collections, view history, and manage your profile.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #4ade80; font-weight: 600; font-size: 14px;">john@example.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: user123</p>
                </div>

                <a href="auth/login.php?role=citizen" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-sign-in-alt"></i> Login as Citizen
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Don't have an account? <a href="auth/register.php" style="color: #4ade80; text-decoration: none; font-weight: 600;">Register here</a>
                </p>
            </div>

            <!-- Collector Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #fbbf24, #f59e0b);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-user-tie" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Collector Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    View assigned tasks, update pickup status, manage routes, and track performance.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #fbbf24; font-weight: 600; font-size: 14px;">rajesh@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: collector123</p>
                </div>

                <a href="auth/login.php?role=collector" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Collector
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Need collector access? <a href="#contact" style="color: #fbbf24; text-decoration: none; font-weight: 600;">Contact admin</a>
                </p>
            </div>

            <!-- Admin Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #667eea, #764ba2);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-user-shield" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Admin Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Manage users, assign collectors, view analytics, and control the entire system.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #667eea; font-weight: 600; font-size: 14px;">admin@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: admin123</p>
                </div>

                <a href="auth/login.php?role=admin" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Admin access only. <a href="#contact" style="color: #667eea; text-decoration: none; font-weight: 600;">Contact support</a>
                </p>
            </div>
        </div>

        <!-- Quick Access Info -->
        <div style="margin-top: 50px; padding: 30px; background: rgba(74, 222, 128, 0.1); border-radius: 15px; border: 1px solid rgba(74, 222, 128, 0.3); max-width: 900px; margin-left: auto; margin-right: auto;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-info-circle" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #4ade80; font-size: 18px;">First Time Here?</h4>
                    <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.6;">
                        Citizens can register for free! Use the demo credentials above to explore the system, or create your own account to start managing waste efficiently.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="features" id="about" style="background: rgba(0, 0, 0, 0.3);">
        <h2 class="section-title">About EcoTrack</h2>
        
        <div style="max-width: 900px; margin: 0 auto; text-align: center; margin-bottom: 60px;">
            <p style="font-size: 20px; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 30px;">
                EcoTrack is a revolutionary waste management platform designed to make cities cleaner, greener, and more sustainable. We connect citizens, waste collectors, and administrators in a seamless ecosystem.
            </p>
            <p style="font-size: 18px; line-height: 1.8; color: rgba(255,255,255,0.8);">
                Our mission is to transform waste management through technology, making it efficient, transparent, and environmentally friendly. Join us in creating a cleaner tomorrow!
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To create a world where waste management is smart, efficient, and sustainable for future generations.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>Empowering communities with innovative technology to manage waste effectively and protect our environment.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Our Values</h3>
                <p>Sustainability, Innovation, Transparency, and Community-driven solutions for a better tomorrow.</p>
            </div>
        </div>

        <div style="margin-top: 60px; padding: 40px; background: rgba(74, 222, 128, 0.1); border-radius: 20px; border: 1px solid rgba(74, 222, 128, 0.3);">
            <h3 style="text-align: center; font-size: 32px; margin-bottom: 30px;">How It Works</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">1</div>
                    <h4 style="margin-bottom: 10px;">Register</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Sign up as a citizen or collector</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">2</div>
                    <h4 style="margin-bottom: 10px;">Request Pickup</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Schedule waste collection easily</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">3</div>
                    <h4 style="margin-bottom: 10px;">Track Status</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Monitor collection in real-time</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">4</div>
                    <h4 style="margin-bottom: 10px;">Get Collected</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Waste collected efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="features" id="contact">
        <h2 class="section-title">Get In Touch</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; max-width: 1200px; margin: 0 auto;">
            <!-- Contact Info -->
            <div>
                <h3 style="font-size: 32px; margin-bottom: 20px;">Contact Information</h3>
                <p style="color: rgba(255,255,255,0.8); font-size: 18px; line-height: 1.8; margin-bottom: 40px;">
                    Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                </p>

                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Address</h4>
                            <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                                123 Green Street<br>
                                Eco City, EC 12345<br>
                                India
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-phone" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Phone</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                +91 98765 43210<br>
                                +91 98765 43211
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-envelope" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Email</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                info@ecotrack.com<br>
                                support@ecotrack.com
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-clock" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Working Hours</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div style="margin-top: 40px;">
                    <h4 style="margin-bottom: 20px; font-size: 18px;">Follow Us</h4>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 40px;">
                <h3 style="font-size: 28px; margin-bottom: 20px;">Send Us a Message</h3>

                <?php if ($contact_success): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo $contact_success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($contact_error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $contact_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="#contact">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="What's this about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" placeholder="Your message here..." required></textarea>
                    </div>

                    <button type="submit" name="send_message" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer style="padding: 60px 100px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <div class="logo" style="margin-bottom: 20px; font-size: 24px;">
                    <i class="fas fa-recycle"></i>
                    <span>EcoTrack</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                    Making cities cleaner and greener through smart waste management technology.
                </p>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="#home" style="color: rgba(255,255,255,0.7); text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="#features" style="color: rgba(255,255,255,0.7); text-decoration: none;">Features</a></li>
                    <li style="margin-bottom: 10px;"><a href="#about" style="color: rgba(255,255,255,0.7); text-decoration: none;">About Us</a></li>
                    <li style="margin-bottom: 10px;"><a href="#contact" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Services</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Waste Collection</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Recycling Services</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Route Optimization</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Analytics & Reports</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Get Started</h4>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">
                    Join EcoTrack today and be part of the green revolution!
                </p>
                <a href="auth/register.php" class="btn btn-primary" style="display: inline-block;">
                    <i class="fas fa-user-plus"></i> Sign Up Now
                </a>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; text-align: center;">
            <p style="color: rgba(255,255,255,0.7);">
                &copy; 2024 EcoTrack - Smart Waste Management System. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Feature card hover effects
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'rgba(74, 222, 128, 0.5)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
            });
        });
        document.querySelectorAll('a[href="#"]').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';
                this.style.transform = 'translateY(-5px)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.1)';
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php
// Handle Contact Form Submission
$contact_success = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    require_once 'config/database.php';
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $contact_error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = "Invalid email format!";
    } else {
        // In production, send actual email or save to database
        $contact_success = "Thank you for contacting us! We'll get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Smart Waste Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav id="navbar">
        <div class="logo">
            <i class="fas fa-recycle"></i>
            <span>EcoTrack</span>
        </div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#login-section">Login</a></li>
            <li><a href="#about">About</a></li>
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
                <path d="M250,150 L250,350 M150,250 L350,250" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                <circle cx="250" cy="250" r="30" fill="#4ade80"/>
            </svg>
        </div>
    </section>

    <section class="features" id="features">
        <h2 class="section-title">Why Choose EcoTrack?</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Smart Route Optimization</h3>
                <p>AI-powered route planning reduces fuel consumption and collection time by up to 40%.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Real-Time Notifications</h3>
                <p>Stay updated with instant alerts on pickup schedules, status changes, and reminders.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h3>Recycling Tracking</h3>
                <p>Monitor your environmental impact and earn rewards for consistent recycling habits.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Advanced Analytics</h3>
                <p>Comprehensive reports and insights for data-driven waste management decisions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Mobile Friendly</h3>
                <p>Access from anywhere with our responsive design optimized for all devices.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure & Reliable</h3>
                <p>Enterprise-grade security ensuring your data is always protected and private.</p>
            </div>
        </div>
    </section>

    <section class="stats">
        <h2 class="section-title">Our Impact</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">200K+</div>
                <div class="stat-label">Waste Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Tons Recycled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Login Options Section -->
    <section class="features" style="background: rgba(0, 0, 0, 0.3);" id="login-section">
        <h2 class="section-title">Access Your Dashboard</h2>
        <p style="text-align: center; font-size: 18px; color: rgba(255,255,255,0.8); margin-bottom: 50px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Select your role to login and access your personalized dashboard
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto;">
            <!-- Citizen Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #4ade80, #22c55e);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(74, 222, 128, 0.4);">
                    <i class="fas fa-user" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Citizen Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Request waste pickup, track collections, view history, and manage your profile.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #4ade80; font-weight: 600; font-size: 14px;">john@example.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: user123</p>
                </div>

                <a href="auth/login.php?role=citizen" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-sign-in-alt"></i> Login as Citizen
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Don't have an account? <a href="auth/register.php" style="color: #4ade80; text-decoration: none; font-weight: 600;">Register here</a>
                </p>
            </div>

            <!-- Collector Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #fbbf24, #f59e0b);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-user-tie" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Collector Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    View assigned tasks, update pickup status, manage routes, and track performance.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #fbbf24; font-weight: 600; font-size: 14px;">rajesh@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: collector123</p>
                </div>

                <a href="auth/login.php?role=collector" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Collector
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Need collector access? <a href="#contact" style="color: #fbbf24; text-decoration: none; font-weight: 600;">Contact admin</a>
                </p>
            </div>

            <!-- Admin Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #667eea, #764ba2);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-user-shield" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Admin Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Manage users, assign collectors, view analytics, and control the entire system.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #667eea; font-weight: 600; font-size: 14px;">admin@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: admin123</p>
                </div>

                <a href="auth/login.php?role=admin" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Admin access only. <a href="#contact" style="color: #667eea; text-decoration: none; font-weight: 600;">Contact support</a>
                </p>
            </div>
        </div>

        <!-- Quick Access Info -->
        <div style="margin-top: 50px; padding: 30px; background: rgba(74, 222, 128, 0.1); border-radius: 15px; border: 1px solid rgba(74, 222, 128, 0.3); max-width: 900px; margin-left: auto; margin-right: auto;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-info-circle" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #4ade80; font-size: 18px;">First Time Here?</h4>
                    <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.6;">
                        Citizens can register for free! Use the demo credentials above to explore the system, or create your own account to start managing waste efficiently.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="features" id="about" style="background: rgba(0, 0, 0, 0.3);">
        <h2 class="section-title">About EcoTrack</h2>
        
        <div style="max-width: 900px; margin: 0 auto; text-align: center; margin-bottom: 60px;">
            <p style="font-size: 20px; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 30px;">
                EcoTrack is a revolutionary waste management platform designed to make cities cleaner, greener, and more sustainable. We connect citizens, waste collectors, and administrators in a seamless ecosystem.
            </p>
            <p style="font-size: 18px; line-height: 1.8; color: rgba(255,255,255,0.8);">
                Our mission is to transform waste management through technology, making it efficient, transparent, and environmentally friendly. Join us in creating a cleaner tomorrow!
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To create a world where waste management is smart, efficient, and sustainable for future generations.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>Empowering communities with innovative technology to manage waste effectively and protect our environment.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Our Values</h3>
                <p>Sustainability, Innovation, Transparency, and Community-driven solutions for a better tomorrow.</p>
            </div>
        </div>

        <div style="margin-top: 60px; padding: 40px; background: rgba(74, 222, 128, 0.1); border-radius: 20px; border: 1px solid rgba(74, 222, 128, 0.3);">
            <h3 style="text-align: center; font-size: 32px; margin-bottom: 30px;">How It Works</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">1</div>
                    <h4 style="margin-bottom: 10px;">Register</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Sign up as a citizen or collector</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">2</div>
                    <h4 style="margin-bottom: 10px;">Request Pickup</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Schedule waste collection easily</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">3</div>
                    <h4 style="margin-bottom: 10px;">Track Status</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Monitor collection in real-time</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">4</div>
                    <h4 style="margin-bottom: 10px;">Get Collected</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Waste collected efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="features" id="contact">
        <h2 class="section-title">Get In Touch</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; max-width: 1200px; margin: 0 auto;">
            <!-- Contact Info -->
            <div>
                <h3 style="font-size: 32px; margin-bottom: 20px;">Contact Information</h3>
                <p style="color: rgba(255,255,255,0.8); font-size: 18px; line-height: 1.8; margin-bottom: 40px;">
                    Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                </p>

                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Address</h4>
                            <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                                123 Green Street<br>
                                Eco City, EC 12345<br>
                                India
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-phone" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Phone</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                +91 98765 43210<br>
                                +91 98765 43211
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-envelope" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Email</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                info@ecotrack.com<br>
                                support@ecotrack.com
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-clock" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Working Hours</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div style="margin-top: 40px;">
                    <h4 style="margin-bottom: 20px; font-size: 18px;">Follow Us</h4>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 40px;">
                <h3 style="font-size: 28px; margin-bottom: 20px;">Send Us a Message</h3>

                <?php if ($contact_success): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo $contact_success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($contact_error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $contact_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="#contact">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="What's this about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" placeholder="Your message here..." required></textarea>
                    </div>

                    <button type="submit" name="send_message" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer style="padding: 60px 100px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <div class="logo" style="margin-bottom: 20px; font-size: 24px;">
                    <i class="fas fa-recycle"></i>
                    <span>EcoTrack</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                    Making cities cleaner and greener through smart waste management technology.
                </p>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="#home" style="color: rgba(255,255,255,0.7); text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="#features" style="color: rgba(255,255,255,0.7); text-decoration: none;">Features</a></li>
                    <li style="margin-bottom: 10px;"><a href="#about" style="color: rgba(255,255,255,0.7); text-decoration: none;">About Us</a></li>
                    <li style="margin-bottom: 10px;"><a href="#contact" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Services</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Waste Collection</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Recycling Services</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Route Optimization</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Analytics & Reports</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Get Started</h4>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">
                    Join EcoTrack today and be part of the green revolution!
                </p>
                <a href="auth/register.php" class="btn btn-primary" style="display: inline-block;">
                    <i class="fas fa-user-plus"></i> Sign Up Now
                </a>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; text-align: center;">
            <p style="color: rgba(255,255,255,0.7);">
                &copy; 2024 EcoTrack - Smart Waste Management System. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Feature card hover effects
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'rgba(74, 222, 128, 0.5)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
            });
        });
        document.querySelectorAll('a[href="#"]').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';
                this.style.transform = 'translateY(-5px)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.1)';
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php
// Handle Contact Form Submission
$contact_success = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    require_once 'config/database.php';
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $contact_error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = "Invalid email format!";
    } else {
        // In production, send actual email or save to database
        $contact_success = "Thank you for contacting us! We'll get back to you soon.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Smart Waste Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-animation">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav id="navbar">
        <div class="logo">
            <i class="fas fa-recycle"></i>
            <span>EcoTrack</span>
        </div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#login-section">Login</a></li>
            <li><a href="#about">About</a></li>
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
                <path d="M250,150 L250,350 M150,250 L350,250" stroke="#fff" stroke-width="8" stroke-linecap="round"/>
                <circle cx="250" cy="250" r="30" fill="#4ade80"/>
            </svg>
        </div>
    </section>

    <section class="features" id="features">
        <h2 class="section-title">Why Choose EcoTrack?</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Smart Route Optimization</h3>
                <p>AI-powered route planning reduces fuel consumption and collection time by up to 40%.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Real-Time Notifications</h3>
                <p>Stay updated with instant alerts on pickup schedules, status changes, and reminders.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h3>Recycling Tracking</h3>
                <p>Monitor your environmental impact and earn rewards for consistent recycling habits.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Advanced Analytics</h3>
                <p>Comprehensive reports and insights for data-driven waste management decisions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Mobile Friendly</h3>
                <p>Access from anywhere with our responsive design optimized for all devices.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure & Reliable</h3>
                <p>Enterprise-grade security ensuring your data is always protected and private.</p>
            </div>
        </div>
    </section>

    <section class="stats">
        <h2 class="section-title">Our Impact</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">50K+</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">200K+</div>
                <div class="stat-label">Waste Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15K+</div>
                <div class="stat-label">Tons Recycled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Login Options Section -->
    <section class="features" style="background: rgba(0, 0, 0, 0.3);" id="login-section">
        <h2 class="section-title">Access Your Dashboard</h2>
        <p style="text-align: center; font-size: 18px; color: rgba(255,255,255,0.8); margin-bottom: 50px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Select your role to login and access your personalized dashboard
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto;">
            <!-- Citizen Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #4ade80, #22c55e);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(74, 222, 128, 0.4);">
                    <i class="fas fa-user" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Citizen Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Request waste pickup, track collections, view history, and manage your profile.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #4ade80; font-weight: 600; font-size: 14px;">john@example.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: user123</p>
                </div>

                <a href="auth/login.php?role=citizen" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <i class="fas fa-sign-in-alt"></i> Login as Citizen
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Don't have an account? <a href="auth/register.php" style="color: #4ade80; text-decoration: none; font-weight: 600;">Register here</a>
                </p>
            </div>

            <!-- Collector Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #fbbf24, #f59e0b);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-user-tie" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Collector Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    View assigned tasks, update pickup status, manage routes, and track performance.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #fbbf24; font-weight: 600; font-size: 14px;">rajesh@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: collector123</p>
                </div>

                <a href="auth/login.php?role=collector" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 10px 30px rgba(251, 191, 36, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Collector
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Need collector access? <a href="#contact" style="color: #fbbf24; text-decoration: none; font-weight: 600;">Contact admin</a>
                </p>
            </div>

            <!-- Admin Login -->
            <div class="feature-card" style="text-align: center; position: relative; overflow: hidden; border: 2px solid transparent; transition: all 0.4s ease;">
                <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(to right, #667eea, #764ba2);"></div>
                
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-user-shield" style="font-size: 48px; color: #fff;"></i>
                </div>

                <h3 style="font-size: 28px; margin-bottom: 15px; color: #fff;">Admin Login</h3>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 25px; line-height: 1.6;">
                    Manage users, assign collectors, view analytics, and control the entire system.
                </p>

                <div style="margin-bottom: 25px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Demo Account</p>
                    <p style="margin: 5px 0; color: #667eea; font-weight: 600; font-size: 14px;">admin@ecotrack.com</p>
                    <p style="margin: 0; color: rgba(255,255,255,0.6); font-size: 13px;">Password: admin123</p>
                </div>

                <a href="auth/login.php?role=admin" class="btn" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </a>
                
                <p style="margin-top: 15px; font-size: 14px; color: rgba(255,255,255,0.6);">
                    Admin access only. <a href="#contact" style="color: #667eea; text-decoration: none; font-weight: 600;">Contact support</a>
                </p>
            </div>
        </div>

        <!-- Quick Access Info -->
        <div style="margin-top: 50px; padding: 30px; background: rgba(74, 222, 128, 0.1); border-radius: 15px; border: 1px solid rgba(74, 222, 128, 0.3); max-width: 900px; margin-left: auto; margin-right: auto;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-info-circle" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h4 style="margin: 0 0 8px 0; color: #4ade80; font-size: 18px;">First Time Here?</h4>
                    <p style="margin: 0; color: rgba(255,255,255,0.8); line-height: 1.6;">
                        Citizens can register for free! Use the demo credentials above to explore the system, or create your own account to start managing waste efficiently.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="features" id="about" style="background: rgba(0, 0, 0, 0.3);">
        <h2 class="section-title">About EcoTrack</h2>
        
        <div style="max-width: 900px; margin: 0 auto; text-align: center; margin-bottom: 60px;">
            <p style="font-size: 20px; line-height: 1.8; color: rgba(255,255,255,0.9); margin-bottom: 30px;">
                EcoTrack is a revolutionary waste management platform designed to make cities cleaner, greener, and more sustainable. We connect citizens, waste collectors, and administrators in a seamless ecosystem.
            </p>
            <p style="font-size: 18px; line-height: 1.8; color: rgba(255,255,255,0.8);">
                Our mission is to transform waste management through technology, making it efficient, transparent, and environmentally friendly. Join us in creating a cleaner tomorrow!
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To create a world where waste management is smart, efficient, and sustainable for future generations.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>Empowering communities with innovative technology to manage waste effectively and protect our environment.</p>
            </div>

            <div class="feature-card" style="text-align: center;">
                <div class="feature-icon" style="margin: 0 auto 20px;">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Our Values</h3>
                <p>Sustainability, Innovation, Transparency, and Community-driven solutions for a better tomorrow.</p>
            </div>
        </div>

        <div style="margin-top: 60px; padding: 40px; background: rgba(74, 222, 128, 0.1); border-radius: 20px; border: 1px solid rgba(74, 222, 128, 0.3);">
            <h3 style="text-align: center; font-size: 32px; margin-bottom: 30px;">How It Works</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">1</div>
                    <h4 style="margin-bottom: 10px;">Register</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Sign up as a citizen or collector</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">2</div>
                    <h4 style="margin-bottom: 10px;">Request Pickup</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Schedule waste collection easily</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">3</div>
                    <h4 style="margin-bottom: 10px;">Track Status</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Monitor collection in real-time</p>
                </div>
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 36px; font-weight: bold;">4</div>
                    <h4 style="margin-bottom: 10px;">Get Collected</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Waste collected efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="features" id="contact">
        <h2 class="section-title">Get In Touch</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; max-width: 1200px; margin: 0 auto;">
            <!-- Contact Info -->
            <div>
                <h3 style="font-size: 32px; margin-bottom: 20px;">Contact Information</h3>
                <p style="color: rgba(255,255,255,0.8); font-size: 18px; line-height: 1.8; margin-bottom: 40px;">
                    Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                </p>

                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Address</h4>
                            <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                                123 Green Street<br>
                                Eco City, EC 12345<br>
                                India
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-phone" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Phone</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                +91 98765 43210<br>
                                +91 98765 43211
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-envelope" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Email</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                info@ecotrack.com<br>
                                support@ecotrack.com
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: start; gap: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4ade80, #22c55e); border-radius: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-clock" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 8px; font-size: 18px;">Working Hours</h4>
                            <p style="color: rgba(255,255,255,0.7);">
                                Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div style="margin-top: 40px;">
                    <h4 style="margin-bottom: 20px; font-size: 18px;">Follow Us</h4>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; transition: all 0.3s ease; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 40px;">
                <h3 style="font-size: 28px; margin-bottom: 20px;">Send Us a Message</h3>

                <?php if ($contact_success): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo $contact_success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($contact_error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $contact_error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="#contact">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="What's this about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea name="message" id="message" class="form-control" rows="5" placeholder="Your message here..." required></textarea>
                    </div>

                    <button type="submit" name="send_message" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer style="padding: 60px 100px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <div>
                <div class="logo" style="margin-bottom: 20px; font-size: 24px;">
                    <i class="fas fa-recycle"></i>
                    <span>EcoTrack</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                    Making cities cleaner and greener through smart waste management technology.
                </p>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="#home" style="color: rgba(255,255,255,0.7); text-decoration: none;">Home</a></li>
                    <li style="margin-bottom: 10px;"><a href="#features" style="color: rgba(255,255,255,0.7); text-decoration: none;">Features</a></li>
                    <li style="margin-bottom: 10px;"><a href="#about" style="color: rgba(255,255,255,0.7); text-decoration: none;">About Us</a></li>
                    <li style="margin-bottom: 10px;"><a href="#contact" style="color: rgba(255,255,255,0.7); text-decoration: none;">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Services</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Waste Collection</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Recycling Services</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Route Optimization</a></li>
                    <li style="margin-bottom: 10px;"><a href="auth/register.php" style="color: rgba(255,255,255,0.7); text-decoration: none;">Analytics & Reports</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: 20px; font-size: 18px;">Get Started</h4>
                <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">
                    Join EcoTrack today and be part of the green revolution!
                </p>
                <a href="auth/register.php" class="btn btn-primary" style="display: inline-block;">
                    <i class="fas fa-user-plus"></i> Sign Up Now
                </a>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 30px; text-align: center;">
            <p style="color: rgba(255,255,255,0.7);">
                &copy; 2024 EcoTrack - Smart Waste Management System. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Feature card hover effects
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'rgba(74, 222, 128, 0.5)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = 'transparent';
            });
        });
        document.querySelectorAll('a[href="#"]').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';
                this.style.transform = 'translateY(-5px)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.background = 'rgba(255,255,255,0.1)';
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>