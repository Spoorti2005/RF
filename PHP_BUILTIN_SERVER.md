# PHP Built-in Server Setup (No XAMPP/WAMP Needed)

This method uses PHP's built-in development server. You only need to install PHP and MySQL separately.

## Prerequisites
1. Install PHP 8.0+ from: https://windows.php.net/download/
2. Install MySQL 8.0+ from: https://dev.mysql.com/downloads/installer/

## Step 1: Install PHP

1. Download PHP from: https://windows.php.net/download/
   - Choose "Thread Safe" version (ZIP file)
   - Extract to `C:\php`
2. Add PHP to PATH:
   - Search "Environment Variables" in Windows
   - Edit "Path" variable
   - Add: `C:\php`
3. Verify installation:
   ```powershell
   php -v
   ```

## Step 2: Install MySQL

1. Download MySQL Installer: https://dev.mysql.com/downloads/installer/
2. Install MySQL Server
3. During setup, remember the root password you set
4. Start MySQL service (Windows Services)

## Step 3: Create Database

1. Open Command Prompt or MySQL Workbench
2. Connect to MySQL:
   ```bash
   mysql -u root -p
   ```
3. Import database:
   ```sql
   source database/registration_db.sql
   ```
   Or manually:
   ```sql
   CREATE DATABASE registration_db;
   USE registration_db;
   -- Copy and paste contents of database/registration_db.sql
   ```

## Step 4: Update Database Connection

Update `dbconnect.php`:
```php
$host = 'localhost';
$username = 'root';
$password = 'your_mysql_root_password';  // Change this
$database = 'registration_db';
```

## Step 5: Start PHP Server

Open PowerShell/Command Prompt in your project folder:

```bash
php -S localhost:8000
```

## Step 6: Access Application

Open browser: **http://localhost:8000**

## Advantages
✅ Lightweight - only install what you need
✅ No XAMPP/WAMP overhead
✅ Full control over PHP and MySQL versions

## Disadvantages
⚠️ Requires manual installation of PHP and MySQL
⚠️ PHP built-in server is for development only (not production)

## Troubleshooting

**PHP not found?**
- Check PATH environment variable
- Restart terminal after adding PHP to PATH

**MySQL connection error?**
- Make sure MySQL service is running (Windows Services)
- Check username/password in dbconnect.php
- Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`

**Port 8000 in use?**
- Use different port: `php -S localhost:8080`


