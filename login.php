<?php
require_once 'auth.php';
if ($auth->isLoggedIn()) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Hair by Megan Essig</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #faf8f5;
            --ivory: #f4f0ea;
            --espresso: #2d2118;
            --gold: #c9a96e;
            --gold-light: #e0c898;
            --gold-dark: #a8844a;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Jost', sans-serif;
            background: var(--espresso);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .login-container {
            background: var(--cream);
            padding: 2.5rem;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--espresso);
            margin-bottom: 0.5rem;
        }
        
        .login-subtitle {
            font-size: 0.8rem;
            color: #8a7f72;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--espresso);
            font-size: 0.85rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d4cdc2;
            border-radius: 6px;
            background: #fff;
            font-family: 'Jost', sans-serif;
            font-size: 0.9rem;
            color: var(--espresso);
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: var(--gold);
            color: var(--espresso);
            border: none;
            border-radius: 6px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 0.5rem;
        }
        
        .btn-login:hover {
            background: var(--gold-dark);
        }
        
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            display: none;
        }
        
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left: 3px solid #c62828;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 3px solid #2e7d32;
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: #8a7f72;
            font-size: 0.8rem;
            text-decoration: none;
        }
        
        .back-link a:hover {
            color: var(--gold-dark);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">Hair by Megan Essig</div>
            <div class="login-subtitle">Admin Portal</div>
        </div>
        
        <div id="alert" class="alert"></div>
        
        <form id="loginForm">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn-login">Sign In</button>
        </form>
        
        <div class="back-link">
            <a href="index.html">&larr; Back to Website</a>
        </div>
    </div>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const alert = document.getElementById('alert');
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            alert.className = 'alert';
            alert.style.display = 'none';
            
            try {
                const response = await fetch('auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=login&username=' + encodeURIComponent(username) + '&password=' + encodeURIComponent(password)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert.className = 'alert alert-success';
                    alert.textContent = 'Login successful! Redirecting...';
                    alert.style.display = 'block';
                    setTimeout(() => window.location.href = 'admin.php', 1000);
                } else {
                    alert.className = 'alert alert-error';
                    alert.textContent = result.message || 'Invalid credentials';
                    alert.style.display = 'block';
                }
            } catch (err) {
                alert.className = 'alert alert-error';
                alert.textContent = 'Connection error. Please try again.';
                alert.style.display = 'block';
            }
        });
    </script>
</body>
</html>
