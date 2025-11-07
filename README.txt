═══════════════════════════════════════════════════════════════
   ONLINE REGISTRATION SYSTEM - SETUP INSTRUCTIONS
   BCSL504 Project - Web Application Development
═══════════════════════════════════════════════════════════════

📋 PROJECT OVERVIEW
───────────────────
This is a three-page web application for online registration with 
full CRUD operations, file uploads, and data management capabilities.

📁 PROJECT STRUCTURE
────────────────────
├── index.php                # Home Page
├── register.php             # Registration Form (30 fields)
├── view.php                 # View & CRUD Operations
├── dbconnect.php            # Database Connection
├── style.css                # Main Stylesheet
├── script.js                # JavaScript/jQuery Functions
├── database/
│   └── registration_db.sql  # Database Schema
├── uploads/
│   ├── images/              # Profile Pictures
│   └── documents/           # Supporting Documents
└── README.txt               # This file

🔧 INSTALLATION & SETUP
───────────────────────

⚠️  IMPORTANT: Don't want to use XAMPP/WAMP? See ALTERNATIVES!
   Check out these files for better alternatives:
   • ALTERNATIVES_GUIDE.md - Complete comparison of all options
   • DOCKER_SETUP.md - Docker setup (RECOMMENDED - no installation needed!)
   • LARAGON_SETUP.md - Laragon setup (lightweight alternative)
   • PHP_BUILTIN_SERVER.md - PHP built-in server setup

QUICK START WITH DOCKER (Easiest - No Installation):
  1. Install Docker Desktop: https://www.docker.com/products/docker-desktop
  2. Double-click: start-docker.bat
  3. Open browser: http://localhost:8080
  Done! No XAMPP/WAMP needed!

QUICK START WITH LARAGON:
  1. Install Laragon: https://laragon.org/download/
  2. Copy project to: C:\laragon\www\AA\
  3. Start Laragon and click "Start All"
  4. Open browser: http://aa.test or http://localhost/AA/

───────────────────────────────────────────────────────────────
OPTION 1: WAMP SERVER SETUP (Traditional Method)
───────────────────────────────────────────────────────────────

STEP 1: WAMP SERVER SETUP
  1. Make sure WAMP Server is installed and running
  2. Ensure Apache and MySQL services are active (green icon in system tray)
  3. If not running, start WAMP Server and wait for services to start

STEP 2: PLACE PROJECT FILES
  1. Copy this entire project folder to:
     C:\wamp64\www\AA\
  2. Make sure all files are in the correct location

STEP 3: CREATE DATABASE
  1. Open phpMyAdmin: http://localhost/phpmyadmin
  2. Click on "Import" tab
  3. Click "Choose File" and select: database/registration_db.sql
  4. Click "Go" to import the database
  5. Alternatively, you can manually create the database:
     - Create database named: registration_db
     - Import the SQL file or run the SQL commands manually

STEP 4: CONFIGURE DATABASE CONNECTION
  1. Open dbconnect.php
  2. Verify database credentials (default WAMP settings):
     - Host: localhost
     - Username: root
     - Password: (empty/blank)
     - Database: registration_db
  3. If your WAMP has different MySQL credentials, update them in dbconnect.php

STEP 5: SET FILE PERMISSIONS
  1. Right-click on the "uploads" folder
  2. Go to Properties > Security
  3. Ensure the web server has write permissions
  4. Or manually create the folders if they don't exist:
     - uploads/images/
     - uploads/documents/

STEP 6: ACCESS THE APPLICATION
  1. Open your web browser
  2. Navigate to: http://localhost/AA/
  3. You should see the home page

✅ VERIFICATION CHECKLIST
─────────────────────────
  ☐ WAMP Server is running (Apache & MySQL)
  ☐ Database "registration_db" is created
  ☐ All files are in C:\wamp64\www\AA\
  ☐ uploads/images/ folder exists and is writable
  ☐ uploads/documents/ folder exists and is writable
  ☐ Can access http://localhost/AA/ in browser

🎯 FEATURES
───────────

HOME PAGE (index.php)
  • Welcome message and project introduction
  • Navigation links to Registration and View pages
  • Feature highlights

REGISTRATION PAGE (register.php)
  • 30 input fields organized in 4 sections:
    - Personal Information (10 fields)
    - Contact Details (10 fields)
    - Account & Security (5 fields)
    - Preferences & Additional Info (5 fields)
  • File uploads:
    - Profile Picture (images)
    - Supporting Document (PDF, DOC, images)
  • Real-time form validation (JavaScript/jQuery)
  • Server-side validation (PHP)
  • Success/error messages

VIEW PAGE (view.php)
  • Display all registrations in a table
  • Search/Filter functionality
  • CRUD Operations:
    - Create: Add new registration via link
    - Read: View all registrations
    - Update: Edit existing records
    - Delete: Remove records with confirmation
  • View uploaded profile pictures
  • Download/view supporting documents

🔐 SECURITY FEATURES
────────────────────
  • Password hashing (bcrypt)
  • SQL injection prevention (mysqli_real_escape_string)
  • File type validation for uploads
  • File size restrictions
  • Input sanitization

📝 DATABASE INFORMATION
───────────────────────
  Database Name: registration_db
  Table Name: registrations
  Total Fields: 30+ (including timestamps)

🧪 TESTING
──────────
  1. Register a new user with all fields filled
  2. Upload a profile picture (JPG, PNG, GIF)
  3. Upload a supporting document (PDF, DOC)
  4. View all registrations
  5. Search for a user by name or email
  6. Edit a registration
  7. Delete a registration

⚠️ TROUBLESHOOTING
──────────────────

PROBLEM: Database connection error
SOLUTION: 
  - Check if MySQL is running in WAMP
  - Verify database name in dbconnect.php
  - Ensure database is created in phpMyAdmin

PROBLEM: File upload not working
SOLUTION:
  - Check uploads folder permissions
  - Verify folder paths in register.php
  - Check PHP upload_max_filesize in php.ini

PROBLEM: Page shows blank/error
SOLUTION:
  - Check Apache error logs
  - Enable error display in php.ini (display_errors = On)
  - Verify all PHP files have correct syntax

PROBLEM: Styles/JavaScript not loading
SOLUTION:
  - Clear browser cache
  - Check file paths are correct
  - Verify jQuery CDN is accessible

📞 SUPPORT
──────────
For issues or questions:
  1. Check WAMP Server logs
  2. Check browser console for JavaScript errors
  3. Verify all requirements are met
  4. Check file permissions

🔗 USEFUL LINKS
───────────────
  • phpMyAdmin: http://localhost/phpmyadmin
  • WAMP Dashboard: http://localhost/
  • Project Home: http://localhost/AA/

═══════════════════════════════════════════════════════════════
   Developed for BCSL504 - Web Application Development
   Technology Stack: HTML5, CSS3, JavaScript, jQuery, PHP, MySQL
═══════════════════════════════════════════════════════════════

