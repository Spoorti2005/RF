# 🎤 Demo Guide - How to Start Your Application

## ✅ Quick Answer

**No restart needed!** The PHP file changes are already active because Docker uses volume mounting.

---

## 🚀 For Your Demo Later

### Step 1: Start Docker Desktop
1. Open Docker Desktop from Start Menu
2. Wait until it's fully running (whale icon in system tray should be steady)

### Step 2: Start Your Application
**Option A: Double-click (Easiest)**
- Navigate to your project folder: `C:\Users\test\OneDrive\Desktop\AA\`
- Double-click: `start-docker.bat`
- Wait 10-20 seconds for containers to start

**Option B: Command Line**
```bash
cd C:\Users\test\OneDrive\Desktop\AA
docker-compose up -d
```

### Step 3: Access Your Application
- Open browser
- Go to: **http://localhost:8080**
- Your application is ready!

---

## 🛑 How to Stop (When Demo is Done)

**Option A: Double-click (Easiest)**
- Double-click: `stop-docker.bat`

**Option B: Command Line**
```bash
docker-compose down
```

**This stops the containers but keeps your data!**

---

## 📋 Complete Demo Checklist

### Before Demo:
- [ ] Docker Desktop is installed
- [ ] Docker Desktop is running
- [ ] Know where your project folder is
- [ ] Test the application once before demo

### During Demo:
- [ ] Start Docker Desktop (if not running)
- [ ] Double-click `start-docker.bat`
- [ ] Wait 10-20 seconds
- [ ] Open browser to http://localhost:8080
- [ ] Show your registration form
- [ ] Demonstrate file upload
- [ ] Show view page with data

### After Demo:
- [ ] Double-click `stop-docker.bat` (optional, but saves resources)

---

## 🔄 Restart vs No Restart

### When You DON'T Need to Restart:
- ✅ Changed PHP files (register.php, view.php, etc.)
- ✅ Changed HTML/CSS/JavaScript files
- ✅ Changed database connection file
- ✅ Any file changes in your project

**Reason:** Docker uses volume mounting - your files are directly accessible!

### When You DO Need to Restart:
- ⚠️ Changed `docker-compose.yml`
- ⚠️ Changed `Dockerfile`
- ⚠️ Changed `php.ini` (PHP configuration)
- ⚠️ Changed environment variables

**How to restart:**
```bash
docker-compose down
docker-compose up -d
```
Or double-click `stop-docker.bat`, then `start-docker.bat`

---

## 🎯 Quick Demo Script

**1. Start (30 seconds)**
```
1. Open Docker Desktop (if closed)
2. Double-click: start-docker.bat
3. Wait 20 seconds
4. Open: http://localhost:8080
```

**2. Demo (5-10 minutes)**
```
- Show home page
- Fill registration form
- Upload profile picture
- Upload document
- Submit form
- View registrations
- Show search/filter
- Show edit/delete
```

**3. Stop (optional)**
```
- Double-click: stop-docker.bat
```

---

## 💡 Tips for Smooth Demo

1. **Test once before demo** - Make sure everything works
2. **Keep Docker Desktop running** - Don't close it during demo
3. **Have backup plan** - Screenshots or video if internet fails
4. **Check database** - Make sure you have some test data
5. **Browser ready** - Have browser open and ready

---

## 🆘 Quick Troubleshooting

**Can't start?**
- Check Docker Desktop is running (system tray)
- Check port 8080 is free
- Try: `docker-compose down` then `docker-compose up -d`

**Database error?**
- Wait 20-30 seconds after starting (MySQL needs time)
- Check database was created

**Page not loading?**
- Check http://localhost:8080 (not 8000 or 3000)
- Check Docker containers are running: `docker ps`

---

## 📝 Files You Need for Demo

You only need these in your project folder:
- ✅ `start-docker.bat` - Start script
- ✅ `stop-docker.bat` - Stop script (optional)
- ✅ `docker-compose.yml` - Docker configuration
- ✅ `Dockerfile` - PHP configuration
- ✅ All your PHP files (index.php, register.php, view.php, etc.)
- ✅ Database folder with SQL file

**You don't need:**
- ❌ XAMPP/WAMP installed
- ❌ PHP installed on your system
- ❌ MySQL installed on your system

---

## 🎓 Summary

1. **For demo later:** Just double-click `start-docker.bat`
2. **No restart needed:** File changes are instant
3. **Stop when done:** Double-click `stop-docker.bat`
4. **Start again anytime:** Same process!

**Your application is ready to demo! 🎉**

