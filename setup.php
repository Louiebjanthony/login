<?php
/**
 * Setup Script - Run this once to set up the database
 * Access via: http://localhost/setup.php
 *
 * WARNING: Delete this file after successful setup!
 */

// Prevent running if already set up (basic check)
$setupCompleteFile = __DIR__ . '/.setup_complete';
if (file_exists($setupCompleteFile)) {
    die('Setup has already been completed. Delete .setup_complete file to run again.');
}

$errors = [];
$success = [];
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Database credentials (user will enter these)
$dbHost = $_POST['db_host'] ?? 'localhost';
$dbUser = $_POST['db_user'] ?? 'root';
$dbPass = $_POST['db_pass'] ?? '';
$dbName = $_POST['db_name'] ?? 'landing_page_db';

// Step 2: Test connection and create database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 2) {
    try {
        // Connect without database first
        $conn = new PDO(
            "mysql:host=$dbHost;charset=utf8mb4",
            $dbUser,
            $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Create database
        $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $success[] = "Database '$dbName' created successfully!";

        // Connect to the new database
        $conn = new PDO(
            "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
            $dbUser,
            $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Create users table
        $conn->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                email VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                last_login TIMESTAMP NULL,
                INDEX idx_username (username)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        $success[] = "Users table created successfully!";

        // Create sessions table
        $conn->exec("
            CREATE TABLE IF NOT EXISTS sessions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                session_token VARCHAR(255) UNIQUE NOT NULL,
                ip_address VARCHAR(45),
                user_agent VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                expires_at TIMESTAMP NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_session_token (session_token),
                INDEX idx_expires_at (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        $success[] = "Sessions table created successfully!";

        // Update config.php
        $configContent = file_get_contents(__DIR__ . '/config.php');
        $configContent = preg_replace(
            "/define\('DB_HOST',\s*'[^']*'\);/",
            "define('DB_HOST', '$dbHost');",
            $configContent
        );
        $configContent = preg_replace(
            "/define\('DB_USER',\s*'[^']*'\);/",
            "define('DB_USER', '$dbUser');",
            $configContent
        );
        $configContent = preg_replace(
            "/define\('DB_PASS',\s*'[^']*'\);/",
            "define('DB_PASS', '$dbPass');",
            $configContent
        );
        $configContent = preg_replace(
            "/define\('DB_NAME',\s*'[^']*'\);/",
            "define('DB_NAME', '$dbName');",
            $configContent
        );
        file_put_contents(__DIR__ . '/config.php', $configContent);
        $success[] = "Configuration file updated successfully!";

        // Create setup complete marker
        file_put_contents($setupCompleteFile, date('Y-m-d H:i:s'));

        $step = 3; // Move to completion step

    } catch(PDOException $e) {
        $errors[] = "Database Error: " . $e->getMessage();
    } catch(Exception $e) {
        $errors[] = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Responsive Landing Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .setup-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #1f2937;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #1f2937;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
        }

        .btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #0056b3;
        }

        .requirements {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .requirements h3 {
            color: #1f2937;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .requirements ul {
            margin-left: 20px;
            color: #4b5563;
        }

        .requirements li {
            margin-bottom: 8px;
        }

        .success-icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .help-text {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }

        .warning {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <?php if ($step === 1): ?>
            <h1>Setup Wizard</h1>
            <p class="subtitle">Let's set up your database</p>

            <div class="requirements">
                <h3>Requirements Check</h3>
                <ul>
                    <li>PHP Version: <strong><?php echo phpversion(); ?></strong> <?php echo version_compare(phpversion(), '7.4.0', '>=') ? '✅' : '❌ (7.4+ required)'; ?></li>
                    <li>PDO Extension: <?php echo extension_loaded('pdo') ? '✅' : '❌'; ?></li>
                    <li>PDO MySQL: <?php echo extension_loaded('pdo_mysql') ? '✅' : '❌'; ?></li>
                    <li>Config File: <?php echo file_exists('config.php') ? '✅' : '❌'; ?></li>
                </ul>
            </div>

            <form method="POST" action="?step=2">
                <div class="form-group">
                    <label>Database Host</label>
                    <input type="text" name="db_host" value="<?php echo htmlspecialchars($dbHost); ?>" required>
                    <div class="help-text">Usually "localhost"</div>
                </div>

                <div class="form-group">
                    <label>Database Username</label>
                    <input type="text" name="db_user" value="<?php echo htmlspecialchars($dbUser); ?>" required>
                    <div class="help-text">Your MySQL username</div>
                </div>

                <div class="form-group">
                    <label>Database Password</label>
                    <input type="password" name="db_pass" value="<?php echo htmlspecialchars($dbPass); ?>">
                    <div class="help-text">Leave empty if no password</div>
                </div>

                <div class="form-group">
                    <label>Database Name</label>
                    <input type="text" name="db_name" value="<?php echo htmlspecialchars($dbName); ?>" required>
                    <div class="help-text">Will be created if it doesn't exist</div>
                </div>

                <button type="submit" class="btn">Install Database</button>
            </form>

        <?php elseif ($step === 2): ?>
            <h1>Installing...</h1>
            <p class="subtitle">Please wait while we set up your database</p>

            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>

            <?php foreach ($success as $msg): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>

        <?php elseif ($step === 3): ?>
            <div class="success-icon">🎉</div>
            <h1>Setup Complete!</h1>
            <p class="subtitle">Your database has been configured successfully</p>

            <?php foreach ($success as $msg): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>

            <div class="warning">
                <strong>⚠️ Important Security Notice:</strong><br>
                Please delete this setup.php file immediately for security reasons!
            </div>

            <a href="index.php" class="btn" style="display: inline-block; text-decoration: none; text-align: center;">Go to Login Page</a>
        <?php endif; ?>
    </div>
</body>
</html>
