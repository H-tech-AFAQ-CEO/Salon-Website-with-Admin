<?php
/**
 * Setup Admin User Script
 * Run this file to create/reset the admin user
 */
require_once 'db.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Admin User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { color: #28a745; padding: 15px; background: #d4edda; border-radius: 5px; margin: 15px 0; }
        .error { color: #dc3545; padding: 15px; background: #f8d7da; border-radius: 5px; margin: 15px 0; }
        .info { color: #0c5460; padding: 15px; background: #d1ecf1; border-radius: 5px; margin: 15px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔧 Admin User Setup</h1>
        
        <?php
        $conn = getDB();
        
        if (!$conn) {
            echo '<div class="error">❌ Database connection failed!</div>';
            echo '<p>Please check your database settings in <code>db.php</code></p>';
            echo '<p>Make sure:</p>';
            echo '<ul>';
            echo '<li>MySQL is running</li>';
            echo '<li>The database "salon_booking" exists</li>';
            echo '<li>Username and password are correct</li>';
            echo '</ul>';
        } else {
            echo '<div class="info">✅ Database connected successfully!</div>';
            
            // Create admin user with plain password
            $username = 'admin';
            $password = 'admin123';
            $email = 'admin@salon.com';
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if admin exists
            $check = $conn->query("SELECT id FROM admins WHERE username = 'admin'");
            
            if ($check && $check->num_rows > 0) {
                // Update existing admin
                $stmt = $conn->prepare("UPDATE admins SET password = ?, email = ? WHERE username = ?");
                $stmt->bind_param("sss", $hashedPassword, $email, $username);
                
                if ($stmt->execute()) {
                    echo '<div class="success">✅ Admin user updated successfully!</div>';
                    echo '<p><strong>Username:</strong> admin</p>';
                    echo '<p><strong>Password:</strong> admin123</p>';
                } else {
                    echo '<div class="error">❌ Failed to update admin: ' . $stmt->error . '</div>';
                }
            } else {
                // Insert new admin
                $stmt = $conn->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $hashedPassword, $email);
                
                if ($stmt->execute()) {
                    echo '<div class="success">✅ Admin user created successfully!</div>';
                    echo '<p><strong>Username:</strong> admin</p>';
                    echo '<p><strong>Password:</strong> admin123</p>';
                } else {
                    echo '<div class="error">❌ Failed to create admin: ' . $stmt->error . '</div>';
                }
            }
            
            // Verify the password works
            $verify = $conn->query("SELECT password FROM admins WHERE username = 'admin'");
            if ($verify) {
                $row = $verify->fetch_assoc();
                if (password_verify('admin123', $row['password'])) {
                    echo '<div class="success">✅ Password verification: PASSED</div>';
                } else {
                    echo '<div class="error">❌ Password verification: FAILED</div>';
                }
            }
        }
        ?>
        
        <br>
        <a href="login.php" class="btn">Go to Login Page</a>
    </div>
</body>
</html>
