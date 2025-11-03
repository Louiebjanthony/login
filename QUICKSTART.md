# Quick Start Guide

Get your responsive landing page up and running in 5 minutes!

## Method 1: Automatic Setup (Recommended)

### Step 1: Start Your Web Server

**Using XAMPP:**
1. Start Apache and MySQL from XAMPP Control Panel
2. Copy all project files to `C:/xampp/htdocs/landing-page/`

**Using PHP Built-in Server (Development):**
```bash
cd /path/to/project
php -S localhost:8000
```

### Step 2: Run Setup Script

1. Open your browser and go to:
   - XAMPP: `http://localhost/landing-page/setup.php`
   - PHP Server: `http://localhost:8000/setup.php`

2. Enter your database credentials:
   - Host: `localhost`
   - Username: `root` (default for XAMPP/WAMP)
   - Password: (leave empty for XAMPP, or enter your MySQL password)
   - Database: `landing_page_db`

3. Click "Install Database"

4. When complete, **DELETE setup.php** for security

5. Go to the login page and create your first account!

---

## Method 2: Manual Setup

### Step 1: Create Database

Open MySQL command line or phpMyAdmin:

```sql
CREATE DATABASE landing_page_db;
USE landing_page_db;
```

### Step 2: Import Schema

Run the SQL from `database.sql`:

```bash
mysql -u root -p landing_page_db < database.sql
```

Or copy-paste the SQL commands from `database.sql` into phpMyAdmin.

### Step 3: Update Config

Edit `config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'landing_page_db');
```

### Step 4: Access the Site

Open `http://localhost/landing-page/index.php` in your browser.

---

## First Time Usage

### Register a New Account

1. Go to the login page
2. Click "Register here"
3. Fill in:
   - Username (minimum 3 characters)
   - Email (optional)
   - Password (minimum 6 characters)
   - Confirm Password
4. Click "Create Account"

### Login

1. Enter your username and password
2. Click "Login"
3. You'll be redirected to your home dashboard

---

## Responsive Testing

Test the responsive design by:

1. **Browser DevTools**: Press F12 and toggle device toolbar
2. **Resize Browser**: Make your browser window smaller/larger
3. **Real Devices**: Test on your phone and tablet

### Breakpoints:
- 📱 Mobile: < 768px
- 📱 Tablet: 768px - 1023px
- 💻 Desktop: 1024px - 1439px
- 🖥️ Large Desktop: 1440px+

---

## Troubleshooting

### "Cannot connect to database"
- Check if MySQL is running
- Verify credentials in `config.php`
- Make sure database exists

### "Page not found" or 404 errors
- Check if files are in the correct directory
- Verify web server is running
- Check file permissions (Linux/Mac)

### "White page" or "Blank screen"
- Enable error display in PHP temporarily:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```
- Check Apache/PHP error logs

### Sessions not working
- Check if `session.save_path` directory exists and is writable
- Enable cookies in your browser

---

## File Structure

```
landing-page/
├── config.php          # Database config
├── database.sql        # DB schema
├── index.php           # Login page
├── register.php        # Registration
├── home.php            # Dashboard
├── logout.php          # Logout handler
├── styles.css          # Responsive CSS
├── setup.php           # Setup wizard
├── .htaccess           # Apache config
├── README.md           # Full documentation
└── QUICKSTART.md       # This file
```

---

## Next Steps

1. **Customize Design**: Edit `styles.css` to match your brand
2. **Add Features**: Extend functionality in PHP files
3. **Deploy**: Move to production server with SSL
4. **Security**: Review security checklist in README.md

---

## Need Help?

- 📖 Check `README.md` for detailed documentation
- 🔧 Review PHP error logs
- 🗄️ Verify MySQL database connection
- 🌐 Test in different browsers

---

## Production Checklist

Before going live:

- [ ] Delete `setup.php`
- [ ] Enable HTTPS/SSL
- [ ] Update `config.php` security settings
- [ ] Set strong database passwords
- [ ] Disable error display
- [ ] Enable error logging
- [ ] Test all functionality
- [ ] Back up database
- [ ] Update `.htaccess` for production

---

**You're all set! Enjoy your responsive landing page! 🎉**
