# Fully Responsive Landing Page - PHP & MySQL

A modern, fully responsive landing page with user authentication built using PHP and MySQL.

## Features

- **Responsive Design**: Mobile-first approach with breakpoints for tablets, desktops, and large screens
- **User Authentication**: Secure login and registration system
- **Password Security**: Bcrypt password hashing
- **Session Management**: Secure PHP sessions
- **MySQL Database**: Structured data storage
- **Form Validation**: Client-side and server-side validation
- **Clean UI/UX**: Modern card-based design with smooth animations
- **Dark Mode Support**: Automatic dark mode based on user preferences
- **Accessibility**: WCAG compliant with keyboard navigation support
- **Security**: Protection against SQL injection, XSS, and other common vulnerabilities

## Project Structure

```
.
├── config.php          # Database configuration and helper functions
├── database.sql        # MySQL database schema
├── index.php           # Login page
├── register.php        # Registration page
├── home.php            # User dashboard (protected)
├── logout.php          # Logout handler
├── styles.css          # Responsive CSS stylesheet
└── README.md           # This file
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Apache/Nginx web server
- PDO PHP Extension
- mod_rewrite (for Apache)

## Installation

### Step 1: Database Setup

1. Create a new MySQL database:
```sql
CREATE DATABASE landing_page_db;
```

2. Import the database schema:
```bash
mysql -u root -p landing_page_db < database.sql
```

Or manually run the SQL commands from `database.sql` in your MySQL client.

### Step 2: Configure Database Connection

Edit `config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_USER', 'root');           // Your database username
define('DB_PASS', '');               // Your database password
define('DB_NAME', 'landing_page_db'); // Your database name
```

### Step 3: Set Up Web Server

#### For Apache (with XAMPP/WAMP/MAMP):

1. Copy all files to your web server's document root:
   - XAMPP: `C:/xampp/htdocs/landing-page/`
   - WAMP: `C:/wamp/www/landing-page/`
   - Linux: `/var/www/html/landing-page/`

2. Ensure `.htaccess` is enabled (if you create one for URL rewriting)

3. Access the site at: `http://localhost/landing-page/`

#### For Nginx:

1. Copy files to your web root (e.g., `/var/www/landing-page/`)

2. Add this location block to your Nginx configuration:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

3. Restart Nginx: `sudo systemctl restart nginx`

#### Using PHP Built-in Server (Development Only):

```bash
cd /path/to/project
php -S localhost:8000
```

Then visit: `http://localhost:8000`

### Step 4: Set Permissions (Linux/Mac)

```bash
chmod 755 *.php
chmod 644 config.php  # More restrictive for config
```

## Usage

### Registration

1. Navigate to `index.php` (login page)
2. Click "Register here" link
3. Fill in the registration form:
   - Username (required, min 3 characters)
   - Email (optional)
   - Password (required, min 6 characters)
   - Confirm Password (required)
4. Click "Create Account"
5. You'll be redirected to the login page

### Login

1. Enter your username and password
2. Click "Login"
3. Upon successful authentication, you'll be redirected to the home page

### Logout

Click the "Logout" button on the home page to end your session.

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **Prepared Statements**: All database queries use PDO prepared statements to prevent SQL injection
- **XSS Protection**: All user input is sanitized and escaped
- **Session Security**:
  - HttpOnly cookies
  - Secure session configuration
  - Session regeneration on login
- **CSRF Protection**: Can be enhanced with tokens (recommended for production)
- **Input Validation**: Both client-side and server-side validation

## Responsive Breakpoints

- **Mobile**: < 768px (default)
- **Tablet**: 768px - 1023px
- **Desktop**: 1024px - 1439px
- **Large Desktop**: 1440px+

## Customization

### Changing Colors

Edit the CSS variables in `styles.css`:

```css
:root {
    --primary-color: #007bff;
    --secondary-color: #6c757d;
    --success-color: #10b981;
    --error-color: #ef4444;
    /* ... more variables */
}
```

### Database Schema

The database includes two tables:

1. **users**: Stores user credentials and information
2. **sessions**: Optional table for advanced session management

## Troubleshooting

### "Database connection failed"

- Verify MySQL is running
- Check database credentials in `config.php`
- Ensure the database exists

### "Call to undefined function password_hash()"

- Update to PHP 5.5 or higher

### Page shows PHP code instead of rendering

- Ensure PHP is installed and configured
- Check that files have `.php` extension
- Verify web server is configured to process PHP files

### Sessions not working

- Check that session directory is writable
- Verify `session.save_path` in `php.ini`
- Ensure cookies are enabled in browser

## Production Deployment

Before deploying to production:

1. **Update config.php**:
   - Change session.cookie_secure to 1 (requires HTTPS)
   - Use strong database passwords
   - Consider using environment variables for sensitive data

2. **Enable HTTPS**: Use SSL/TLS certificates (Let's Encrypt)

3. **Add CSRF Protection**: Implement CSRF tokens for forms

4. **Error Handling**: Disable display_errors and log errors instead

5. **Add Rate Limiting**: Prevent brute force attacks

6. **Database Backups**: Set up regular automated backups

7. **Update Dependencies**: Keep PHP and MySQL updated

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## License

This project is open source and available for personal and commercial use.

## Support

For issues or questions, please check:
- PHP documentation: https://www.php.net/docs.php
- MySQL documentation: https://dev.mysql.com/doc/

## Credits

Built with modern web standards and best practices for PHP and MySQL development.
