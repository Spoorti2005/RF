# 🚀 Quick Start Guide - Get Your App Running Fast!

## ⚡ Fastest Way: Docker (Recommended)

**Perfect if:** You want zero hassle and don't want to install PHP/MySQL on your system.

### Steps:
1. **Install Docker Desktop**
   - Download: https://www.docker.com/products/docker-desktop
   - Install and restart if needed
   - Make sure Docker Desktop is running

2. **Start the app**
   - Double-click `start-docker.bat`
   - Wait for it to start
   - Open browser: **http://localhost:8080**

3. **Stop when done**
   - Double-click `stop-docker.bat`

**That's it!** No database setup needed - Docker does everything automatically.

---

## 🎯 Easy Alternative: Laragon

**Perfect if:** You prefer a lightweight Windows-native solution.

### Steps:
1. **Install Laragon**
   - Download: https://laragon.org/download/
   - Install and start Laragon

2. **Setup project**
   - Copy project to: `C:\laragon\www\AA\`
   - Click "Start All" in Laragon

3. **Create database**
   - Right-click Laragon icon → Database → HeidiSQL
   - Import `database/registration_db.sql`

4. **Access app**
   - Browser: **http://aa.test** or **http://localhost/AA/**

---

## 💻 Simple Alternative: PHP Built-in Server

**Perfect if:** You already have PHP installed and want minimal setup.

### Steps:
1. **Install PHP** (if not installed)
   - Download: https://windows.php.net/download/
   - Extract to `C:\php` and add to PATH

2. **Install MySQL** (if not installed)
   - Download: https://dev.mysql.com/downloads/installer/

3. **Create database**
   ```bash
   mysql -u root -p
   source database/registration_db.sql
   ```

4. **Start server**
   - Double-click `start-php-server.bat`
   - Or run: `php -S localhost:8000`

5. **Access app**
   - Browser: **http://localhost:8000**

---

## 📊 Which Should I Choose?

| Your Situation | Best Choice |
|----------------|-------------|
| First time setting up | **Docker** |
| Want something easy | **Laragon** |
| Already have PHP installed | **PHP Built-in Server** |
| Want professional setup | **Docker** |
| Windows user, want simplicity | **Laragon** |

---

## ❓ Need More Help?

- **Detailed Docker setup:** See [DOCKER_SETUP.md](DOCKER_SETUP.md)
- **Laragon setup:** See [LARAGON_SETUP.md](LARAGON_SETUP.md)
- **PHP built-in server:** See [PHP_BUILTIN_SERVER.md](PHP_BUILTIN_SERVER.md)
- **Compare all options:** See [ALTERNATIVES_GUIDE.md](ALTERNATIVES_GUIDE.md)

---

## 🐛 Troubleshooting

### Docker won't start?
- Make sure Docker Desktop is running (check system tray)
- Check if port 8080 is free
- Try: `docker-compose down` then `docker-compose up -d`

### Database connection error?
- **Docker:** Wait 10 seconds after starting (MySQL needs time to initialize)
- **Laragon:** Check MySQL is running (green in Laragon)
- **PHP Built-in:** Check MySQL service is running

### Port already in use?
- **Docker:** Change `8080:80` to `8081:80` in `docker-compose.yml`
- **PHP Built-in:** Change port in `start-php-server.bat` to `8001`

---

## ✅ Verify It's Working

1. Open browser to your app URL
2. You should see the home page
3. Click "Registration" and try filling out the form
4. Check if you can view registrations

If all this works, you're good to go! 🎉


