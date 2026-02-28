<?php
/**
 * Authentication System
 */
require_once 'db.php';

class Auth {
    private $sessionName = 'salon_admin';
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION[$this->sessionName]) && 
               isset($_SESSION[$this->sessionName]['id']);
    }
    
    /**
     * Require login - redirect to login if not authenticated
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
    
    /**
     * Get current user
     */
    public function getUser() {
        if (!$this->isLoggedIn()) return null;
        return $_SESSION[$this->sessionName];
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        $conn = getDB();
        if (!$conn) return false;
        
        $stmt = $conn->prepare("SELECT id, username, password, email FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return ['success' => false, 'message' => 'Invalid username or password'];
        }
        
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Update last login
            $updateStmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $updateStmt->bind_param("i", $user['id']);
            $updateStmt->execute();
            
            // Set session
            $_SESSION[$this->sessionName] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email']
            ];
            
            return ['success' => true];
        }
        
        return ['success' => false, 'message' => 'Invalid username or password'];
    }
    
    /**
     * Logout user
     */
    public function logout() {
        if (isset($_SESSION[$this->sessionName])) {
            unset($_SESSION[$this->sessionName]);
        }
        session_destroy();
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        $conn = getDB();
        if (!$conn) return false;
        
        // Verify current password
        $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        $user = $result->fetch_assoc();
        
        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $updateStmt->bind_param("si", $hashedPassword, $userId);
        
        if ($updateStmt->execute()) {
            return ['success' => true, 'message' => 'Password changed successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to change password'];
    }
}

$auth = new Auth();

// Handle AJAX login requests
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Content-Type: application/json');
    $result = $auth->login($_POST['username'] ?? '', $_POST['password'] ?? '');
    echo json_encode($result);
    exit;
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth->logout();
    header('Location: login.php');
    exit;
}
