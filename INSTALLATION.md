# Installation Guide

Complete step-by-step installation instructions for the Responsive Landing Page.

---

## 📋 Prerequisites

Before you begin, ensure you have:

- ✅ **PHP 7.4 or higher** installed
- ✅ **MySQL 5.7 or higher** (or MariaDB 10.2+)
- ✅ **Web Server** (Apache, Nginx, or PHP built-in server)
- ✅ **PDO PHP Extension** enabled
- ✅ **Write permissions** on project directory

---

## 🚀 Installation Methods

Choose the method that works best for you:

### Method 1: Automatic Setup Wizard (Easiest) ⭐

1. **Download & Extract**
   ```bash
   # Extract all files to your web directory
   ```

2. **Start Services**
   - **XAMPP**: Start Apache and MySQL
   - **WAMP**: Start all services
   - **Linux**: Ensure Apache and MySQL are running

3. **Access Setup Wizard**
   - Open browser: `http://localhost/landing-page/setup.php`

4. **Enter Database Credentials**
   ```
   Host:     localhost
   User:     root
   Password: (your MySQL password or leave empty)
   Database: landing_page_db
   ```

5. **Complete Installation**
   - Click "Install Database"
   - Wait for success message
   - **Important**: Delete `setup.php` file

6. **Start Using**
   - Go to `http://localhost/landing-page/`
   - Register your first account
   - Login and enjoy!

---

### Method 2: Manual Installation

#### Step 1: Database Setup

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin (`http://localhost/phpmyadmin`)
2. Click "New" to create database
3. Name it: `landing_page_db`
4. Click "Import" tab
5. Choose `database.sql` file
6. Click "Go"

**Option B: Using MySQL Command Line**
```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE landing_page_db;
USE landing_page_db;

# Import schema
SOURCE /path/to/database.sql;
# Or
\. /path/to/database.sql

# Exit
EXIT;
```

**Option C: Using Terminal (Linux/Mac)**
```bash
mysql -u root -p landing_page_db < database.sql
```

#### Step 2: Configure Database Connection

Edit `config.php` and update:

```php
define('DB_HOST', 'localhost');        // Your MySQL host
define('DB_USER', 'your_username');    // Your MySQL username
define('DB_PASS', 'your_password');    // Your MySQL password
define('DB_NAME', 'landing_page_db');  // Your database name
```

#### Step 3: Set Permissions (Linux/Mac only)

```bash
# Make PHP files executable
chmod 755 *.php

# Protect config file
chmod 644 config.php

# Set owner (optional)
chown -R www-data:www-data /path/to/project
```

#### Step 4: Configure Web Server

**For Apache (already configured via .htaccess)**
- Ensure `mod_rewrite` is enabled
- Ensure `.htaccess` is allowed (`AllowOverride All`)

**For Nginx**
Add to your server block:
```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/landing-page;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

#### Step 5: Test Installation

1. Open browser: `http://localhost/landing-page/`
2. You should see the login page
3. Click "Register here" to create an account

---

## 🔧 Installation on Different Platforms

### Windows (XAMPP)

1. **Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install and run

2. **Copy Files**
   ```
   Copy all files to: C:\xampp\htdocs\landing-page\
   ```

3. **Start Services**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

4. **Run Setup**
   - Visit: `http://localhost/landing-page/setup.php`

### Windows (WAMP)

1. **Install WAMP**
   - Download from: http://www.wampserver.com/
   - Install and run

2. **Copy Files**
   ```
   Copy all files to: C:\wamp\www\landing-page\
   ```

3. **Start Services**
   - Start WAMP (should be green icon)

4. **Run Setup**
   - Visit: `http://localhost/landing-page/setup.php`

### macOS (MAMP)

1. **Install MAMP**
   - Download from: https://www.mamp.info/
   - Install and run

2. **Copy Files**
   ```
   Copy all files to: /Applications/MAMP/htdocs/landing-page/
   ```

3. **Start Services**
   - Click "Start Servers"

4. **Run Setup**
   - Visit: `http://localhost:8888/landing-page/setup.php`

### Linux (Ubuntu/Debian)

1. **Install LAMP Stack**
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql
   ```

2. **Copy Files**
   ```bash
   sudo cp -r landing-page /var/www/html/
   ```

3. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/landing-page
   sudo chmod -R 755 /var/www/html/landing-page
   ```

4. **Enable Apache Modules**
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

5. **Run Setup**
   - Visit: `http://localhost/landing-page/setup.php`

### Docker (Advanced)

Create `docker-compose.yml`:
```yaml
version: '3.8'
services:
  web:
    image: php:7.4-apache
    ports:
      - "8080:80"
    volumes:
      - ./:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:5.7
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: landing_page_db
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

Run:
```bash
docker-compose up -d
```

---

## 🧪 Testing Installation

### 1. Check PHP Version
```bash
php -v
```
Should show 7.4 or higher.

### 2. Check MySQL Connection
```bash
mysql -u root -p -e "SELECT VERSION();"
```

### 3. Check PHP Extensions
```bash
php -m | grep -E "pdo|pdo_mysql"
```

### 4. Test Web Access
Visit: `http://localhost/landing-page/`

### 5. Check File Permissions
```bash
ls -la /path/to/landing-page/
```

---

## 🐛 Troubleshooting

### Problem: "Cannot connect to database"

**Solution:**
1. Check if MySQL is running
   ```bash
   # Linux
   sudo systemctl status mysql

   # Windows (XAMPP Control Panel)
   Check if MySQL is started
   ```

2. Verify credentials in `config.php`
3. Test MySQL connection:
   ```bash
   mysql -u root -p
   ```

### Problem: "404 Not Found"

**Solution:**
1. Check file location
2. Verify web server is running
3. Check DocumentRoot in Apache config

### Problem: "Forbidden" or "403 Error"

**Solution:**
1. Check file permissions:
   ```bash
   chmod -R 755 /path/to/project
   ```
2. Check Apache configuration (`AllowOverride All`)

### Problem: "White page" or "Blank screen"

**Solution:**
1. Enable error display temporarily:
   ```php
   // Add to top of index.php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```
2. Check PHP error logs:
   ```bash
   # Linux
   tail -f /var/log/apache2/error.log

   # XAMPP
   C:\xampp\apache\logs\error.log
   ```

### Problem: "Setup.php not found after installation"

**Solution:**
This is normal! Delete `setup.php` after installation for security.
Go directly to: `http://localhost/landing-page/index.php`

### Problem: "Sessions not working"

**Solution:**
1. Check session save path:
   ```php
   <?php
   echo session_save_path();
   ?>
   ```
2. Ensure directory exists and is writable:
   ```bash
   sudo chmod 777 /var/lib/php/sessions
   ```

### Problem: ".htaccess not working"

**Solution:**
1. Enable mod_rewrite:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```
2. Update Apache config:
   ```apache
   <Directory /var/www/html>
       AllowOverride All
   </Directory>
   ```

---

## ✅ Post-Installation Checklist

After installation:

- [ ] Database created successfully
- [ ] All tables exist (users, sessions)
- [ ] `config.php` updated with correct credentials
- [ ] Setup.php deleted (security)
- [ ] Login page loads correctly
- [ ] Can register new account
- [ ] Can login successfully
- [ ] Logout works properly
- [ ] Session persists after page reload
- [ ] Responsive design works on mobile
- [ ] Test in different browsers

---

## 🔐 Security Hardening

After basic installation:

1. **Delete Setup Files**
   ```bash
   rm setup.php
   ```

2. **Secure config.php**
   ```bash
   chmod 600 config.php
   ```

3. **Enable HTTPS** (Production)
   - Install SSL certificate
   - Update `config.php`: `SESSION_SECURE=1`

4. **Strong Passwords**
   - Change default MySQL root password
   - Use strong application passwords

5. **File Permissions** (Linux)
   ```bash
   find . -type f -exec chmod 644 {} \;
   find . -type d -exec chmod 755 {} \;
   chmod 600 config.php
   ```

---

## 📞 Getting Help

If you encounter issues:

1. **Check Logs**
   - PHP error log
   - MySQL error log
   - Apache/Nginx error log

2. **Verify Requirements**
   - PHP version
   - MySQL version
   - Required extensions

3. **Test Components**
   - Database connection
   - Web server access
   - File permissions

4. **Review Documentation**
   - README.md
   - QUICKSTART.md
   - PROJECT_OVERVIEW.md

---

## 🎉 Success!

If you can:
- ✅ See the login page
- ✅ Register a new account
- ✅ Login successfully
- ✅ View the home dashboard
- ✅ Logout properly

**Congratulations! Your installation is complete!**

---

Next steps:
- 📖 Read PROJECT_OVERVIEW.md
- 🎨 Customize styles.css
- 🔧 Add new features
- 🚀 Deploy to production
