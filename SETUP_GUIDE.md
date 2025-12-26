# 🚀 EcoTrack - Waste Management System Setup Guide

## 📋 Prerequisites

Before starting, make sure you have:
- ✅ XAMPP/WAMP/MAMP installed (PHP 7.4+ & MySQL)
- ✅ VS Code or any code editor
- ✅ Web browser (Chrome/Firefox recommended)

---

## 🛠️ Step-by-Step Setup

### **Step 1: Create Project Folder Structure**

Create this exact folder structure in your `htdocs` folder (for XAMPP):

```
C:\xampp\htdocs\waste_management\
│
├── config/
│   └── database.php
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── dashboard.css
│   ├── js/
│   │   └── main.js
│   └── images/
│       └── uploads/
│
├── admin/
│   └── (will create later)
│
├── citizen/
│   └── (will create later)
│
├── collector/
│   └── (will create later)
│
├── includes/
│   └── session_check.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── forgot_password.php
│
├── database/
│   └── waste_management.sql
│
└── index.php
```

---

### **Step 2: Create Database**

1. **Start XAMPP** and start Apache & MySQL
2. Open **phpMyAdmin**: `http://localhost/phpmyadmin`
3. Click **"New"** to create a database
4. Database name: `waste_management`
5. Collation: `utf8mb4_general_ci`
6. Click **"Create"**
7. Go to **SQL** tab
8. Copy the entire SQL code from `database/waste_management.sql`
9. Paste and click **"Go"**
10. ✅ Database tables created!

---

### **Step 3: Configure Database Connection**

**File: `config/database.php`**

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty for default XAMPP
define('DB_NAME', 'waste_management');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', 'http://localhost/waste_management/');
?>
```

---

### **Step 4: Copy All Files**

Copy the code I provided into these files:

#### **CSS Files:**
1. `assets/css/style.css` - Main stylesheet
2. `assets/css/dashboard.css` - Dashboard styles

#### **JavaScript Files:**
1. `assets/js/main.js` - Common functions

#### **Authentication Pages:**
1. `auth/login.php` - Login page
2. `auth/register.php` - Registration page
3. `auth/logout.php` - Logout script
4. `auth/forgot_password.php` - Password recovery

#### **Other Files:**
1. `index.php` - Landing page
2. `includes/session_check.php` - Session protection

---

### **Step 5: Create Upload Folder**

Create this folder for user uploaded images:
```
waste_management/assets/images/uploads/
```

**Set folder permissions (if needed):**
- Right-click folder → Properties → Security → Edit
- Give "Full Control" to "Users"

---

### **Step 6: Test the System**

1. **Start XAMPP** (Apache + MySQL running)
2. Open browser: `http://localhost/waste_management/`
3. You should see the beautiful landing page! 🎉

---

## 🔐 Demo Login Credentials

The system comes with pre-created demo accounts:

### **Admin Account:**
- **Email:** admin@ecotrack.com
- **Password:** admin123

### **Citizen Account:**
- **Email:** john@example.com
- **Password:** user123

### **Collector Account:**
- **Email:** rajesh@ecotrack.com
- **Password:** collector123

---

## 📂 Files Created So Far

### ✅ **Completed:**
- Database schema (9 tables)
- Database connection file
- Landing page with animations
- Login & Register pages
- Logout script
- Forgot password page
- Session protection
- CSS files (main + dashboard)
- JavaScript helper functions

### ⏳ **Pending (Will Create Next):**
- Admin Dashboard
- Citizen Dashboard
- Collector Dashboard
- Request pickup functionality
- Track status pages
- Reports & Analytics

---

## 🐛 Common Issues & Solutions

### **Issue 1: Database connection failed**
**Solution:** 
- Check if MySQL is running in XAMPP
- Verify database name is `waste_management`
- Check username is `root` and password is empty

### **Issue 2: CSS not loading**
**Solution:**
- Check file paths in HTML `<link>` tags
- Make sure files are in correct folders
- Clear browser cache (Ctrl+Shift+Delete)

### **Issue 3: Cannot login**
**Solution:**
- Make sure database tables are created
- Check if demo users exist in `users` table
- Clear browser cookies and try again

### **Issue 4: Page not found (404)**
**Solution:**
- Check if XAMPP Apache is running
- Verify project is in `htdocs` folder
- Use correct URL: `http://localhost/waste_management/`

---

## 🎯 What to Test Now

1. ✅ Visit landing page
2. ✅ Click "Register Now"
3. ✅ Create a new account
4. ✅ Login with demo accounts
5. ✅ Test forgot password page
6. ✅ Logout and login again

---

## 📞 Next Steps

Once you confirm everything is working, reply with:

1. **"ADMIN DASHBOARD"** - I'll create the complete admin panel
2. **"CITIZEN DASHBOARD"** - I'll create citizen request & tracking pages
3. **"COLLECTOR DASHBOARD"** - I'll create collector task management
4. **"ALL DASHBOARDS"** - I'll create all three at once

---

## 📝 Notes

- This is a **local development** setup
- For production, use proper hosting
- Change default passwords
- Implement actual email sending (PHPMailer)
- Add more security measures (CSRF tokens, prepared statements)

---

**Happy Coding! 🚀**