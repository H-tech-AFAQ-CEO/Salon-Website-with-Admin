<?php
/**
 * Database Connection Configuration
 * Update these values to match your database settings
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'salon_booking');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Get database connection
 * @return mysqli|null
 */
function getDB() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                error_log("Database connection failed: " . $conn->connect_error);
                return null;
            }
            
            // Set charset to UTF-8
            $conn->set_charset('utf8mb4');
            
        } catch (Exception $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    
    return $conn;
}

/**
 * Close database connection
 */
function closeDB() {
    global $conn;
    if ($conn) {
        $conn->close();
        $conn = null;
    }
}

/**
 * Execute a query and return result
 * @param string $sql
 * @param array $params
 * @return mysqli_result|bool
 */
function executeQuery($sql, $params = []) {
    $conn = getDB();
    if (!$conn) return false;
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Execute a query and return affected rows
 * @param string $sql
 * @param array $params
 * @return int
 */
function executeUpdate($sql, $params = []) {
    $conn = getDB();
    if (!$conn) return 0;
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) return 0;
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt->affected_rows;
}

/**
 * Get last inserted ID
 * @return int
 */
function getLastInsertId() {
    $conn = getDB();
    return $conn ? $conn->insert_id : 0;
}

/**
 * Get single row
 * @param string $sql
 * @param array $params
 * @return array|null
 */
function getRow($sql, $params = []) {
    $result = executeQuery($sql, $params);
    if (!$result || $result->num_rows === 0) return null;
    return $result->fetch_assoc();
}

/**
 * Get multiple rows
 * @param string $sql
 * @param array $params
 * @return array
 */
function getRows($sql, $params = []) {
    $result = executeQuery($sql, $params);
    if (!$result) return [];
    
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * Response helper
 * @param bool $success
 * @param mixed $data
 * @param string $message
 */
function jsonResponse($success, $data = null, $message = '') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}

/**
 * Check if request is AJAX
 */
function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}
