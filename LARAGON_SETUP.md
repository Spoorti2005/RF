# Laragon Setup Guide (Lightweight Alternative to XAMPP/WAMP)

Laragon is a fast, lightweight, and powerful local development environment for Windows.

## Why Laragon?
- ✅ Lighter and faster than XAMPP/WAMP
- ✅ Auto virtual hosts
- ✅ Modern PHP versions
- ✅ Easy to use
- ✅ Better for Windows

## Step 1: Download and Install Laragon

1. Download from: https://laragon.org/download/
2. Install Laragon (choose Full version)
3. Start Laragon

## Step 2: Place Your Project

1. Copy your project folder to: `C:\laragon\www\AA\`
   (or any folder, Laragon will auto-detect)

## Step 3: Start Laragon Services

1. Click "Start All" in Laragon
2. Wait for Apache and MySQL to start (green indicators)

## Step 4: Create Database

### Option 1: Using Laragon's Database Manager
1. Right-click Laragon icon → Database → HeidiSQL (or phpMyAdmin)
2. Create new database: `registration_db`
3. Import `database/registration_db.sql`

### Option 2: Using Command Line
```bash
mysql -u root -p
# Password is usually empty or "root"
source database/registration_db.sql
```

## Step 5: Update Database Connection

Update `dbconnect.php`:
```php
$host = 'localhost';
$username = 'root';
$password = '';  // Usually empty for Laragon
$database = 'registration_db';
```

## Step 6: Access Your Application

1. Laragon auto-creates virtual hosts
2. Access via: **http://aa.test** (or http://localhost/AA/)
3. If virtual host doesn't work: **http://localhost/AA/**

## Laragon Features

- **Auto Virtual Hosts**: Project folders automatically get .test domains
- **Modern PHP**: Supports PHP 8.0, 8.1, 8.2, 8.3
- **Database Tools**: Includes HeidiSQL and phpMyAdmin
- **Composer**: Built-in Composer support
- **Git**: Built-in Git support
- **Mail Catcher**: Built-in mail testing

## Useful Laragon Commands

- **Start All**: Start Apache + MySQL
- **Stop All**: Stop all services
- **Restart All**: Restart services
- **Database**: Access database tools
- **Menu → PHP → Version**: Switch PHP versions
- **Menu → Quick add → Virtual Host**: Manually add virtual host

## Advantages over XAMPP/WAMP
✅ Faster startup
✅ Auto virtual hosts
✅ Better Windows integration
✅ More modern PHP versions
✅ Less resource usage
✅ Better UI

## Troubleshooting

**Services won't start?**
- Check if port 80 is free (stop Skype, IIS, etc.)
- Check if port 3306 is free
- Right-click Laragon → Settings → Ports → Change if needed

**Virtual host not working?**
- Make sure project is in `C:\laragon\www\`
- Or manually add: Menu → Quick add → Virtual Host

**Database connection error?**
- Check MySQL is running (green in Laragon)
- Default password is usually empty
- Check in Laragon: Menu → Database → MySQL → Root password


