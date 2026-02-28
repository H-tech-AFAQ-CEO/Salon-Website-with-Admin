<?php
/**
 * Test Database Connection
 * This file tests if the database connection works correctly
 */
require_once 'db.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .success { color: #28a745; padding: 15px; background: #d4edda; border-radius: 5px; margin-bottom: 15px; }
        .error { color: #dc3545; padding: 15px; background: #f8d7da; border-radius: 5px; margin-bottom: 15px; }
        .info { color: #0c5460; padding: 15px; background: #d1ecf1; border-radius: 5px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔌 Database Connection Test</h1>
        
        <?php
        // Test database connection
        $conn = getDB();
        
        if (!$conn) {
            echo '<div class="error">❌ Database connection FAILED!</div>';
            echo '<p>Please check your database credentials in <code>db.php</code></p>';
            echo '<p>Make sure:</p>';
            echo '<ul>';
            echo '<li>MySQL/MariaDB is running</li>';
            echo '<li>The database "salon_booking" exists</li>';
            echo '<li>Username and password are correct</li>';
            echo '</ul>';
        } else {
            echo '<div class="success">✅ Database connected successfully!</div>';
            
            // Test tables exist
            $tables = ['admins', 'services', 'clients', 'appointments', 'portfolio', 'pricing', 'testimonials', 'settings'];
            echo '<div class="info">Checking tables...</div>';
            echo '<table>';
            echo '<tr><th>Table</th><th>Status</th><th>Records</th></tr>';
            
            foreach ($tables as $table) {
                $result = $conn->query("SELECT COUNT(*) as count FROM $table");
                if ($result) {
                    $row = $result->fetch_assoc();
                    echo "<tr><td>$table</td><td style='color:green;'>✓ Exists</td><td>{$row['count']}</td></tr>";
                } else {
                    echo "<tr><td>$table</td><td style='color:red;'>✗ Missing</td><td>0</td></tr>";
                }
            }
            echo '</table>';
            
            // Check admin user
            echo '<h3>Admin Users</h3>';
            $result = $conn->query("SELECT id, username, email FROM admins");
            if ($result && $result->num_rows > 0) {
                echo '<table>';
                echo '<tr><th>ID</th><th>Username</th><th>Email</th></tr>';
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td><td>{$row['email']}</td></tr>";
                }
                echo '</table>';
                echo '<p><strong>Default Login:</strong> username: <code>admin</code>, password: <code>admin123</code></p>';
            } else {
                echo '<p style="color:red;">No admin users found! Run the SQL to create tables.</p>';
            }
            
            // Check services
            echo '<h3>Sample Services</h3>';
            $result = $conn->query("SELECT name, category, price FROM services LIMIT 5");
            if ($result && $result->num_rows > 0) {
                echo '<table>';
                echo '<tr><th>Service</th><th>Category</th><th>Price</th></tr>';
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['name']}</td><td>{$row['category']}</td><td>\${$row['price']}</td></tr>";
                }
                echo '</table>';
            } else {
                echo '<p style="color:orange;">No services found. Add services via admin panel.</p>';
            }
        }
        ?>
        
        <a href="index.php" class="btn">Go to Website</a>
        <a href="login.php" class="btn">Go to Login</a>
        <a href="admin.php" class="btn">Go to Admin</a>
    </div>
</body>
</html>
