# Docker Setup Guide (Recommended Alternative to XAMPP/WAMP)

Docker is the cleanest and most portable way to run your PHP application without installing XAMPP or WAMP.

## Prerequisites
1. Install Docker Desktop for Windows: https://www.docker.com/products/docker-desktop
2. Make sure Docker Desktop is running

## Quick Start

### Step 1: Install Docker Desktop
- Download from: https://www.docker.com/products/docker-desktop
- Install and restart your computer if needed
- Start Docker Desktop (you'll see a whale icon in system tray)

### Step 2: Update Database Configuration
The `dbconnect.php` file needs to be updated for Docker. The database host will be `db` instead of `localhost`.

### Step 3: Start the Application
Open PowerShell or Command Prompt in your project folder and run:

```bash
docker-compose up -d
```

This will:
- Download PHP and MySQL images (first time only)
- Start PHP web server on port 8080
- Start MySQL database
- Automatically create the database and import the SQL file

### Step 4: Access Your Application
- Open browser and go to: **http://localhost:8080**
- Your application should be running!

### Step 5: Stop the Application
When you're done, stop the containers:

```bash
docker-compose down
```

To stop and remove all data:

```bash
docker-compose down -v
```

## Database Connection for Docker
The database connection details are:
- Host: `db` (inside Docker) or `localhost:3306` (from your host machine)
- Username: `user`
- Password: `password`
- Database: `registration_db`
- Root password: `rootpassword`

## Useful Docker Commands

```bash
# View running containers
docker ps

# View logs
docker-compose logs

# View web server logs
docker-compose logs web

# View database logs
docker-compose logs db

# Restart services
docker-compose restart

# Access MySQL command line
docker-compose exec db mysql -u user -ppassword registration_db
```

## Advantages of Docker
✅ No need to install PHP, Apache, or MySQL on your system
✅ Clean separation - doesn't pollute your Windows system
✅ Easy to start/stop
✅ Works the same on Windows, Mac, and Linux
✅ Easy to share with others
✅ Can run multiple projects with different PHP versions

## Troubleshooting

**Port 8080 already in use?**
- Change `8080:80` to `8081:80` (or any other port) in docker-compose.yml

**Port 3306 already in use?**
- Change `3306:3306` to `3307:3306` in docker-compose.yml

**Container won't start?**
- Make sure Docker Desktop is running
- Check Docker logs: `docker-compose logs`
- Try: `docker-compose down` then `docker-compose up -d` again

**Database connection errors?**
- Wait a few seconds after starting containers for MySQL to initialize
- Check if database was created: `docker-compose exec db mysql -u user -ppassword -e "SHOW DATABASES;"`


