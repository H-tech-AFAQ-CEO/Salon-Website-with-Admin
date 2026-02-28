<?php
/**
 * Settings API
 */
require_once '../db.php';

header('Content-Type: application/json');

// Get all settings
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $settings = getRows("SELECT * FROM settings");
    
    $result = [];
    foreach ($settings as $s) {
        $result[$s['setting_key']] = $s['setting_value'];
    }
    
    echo json_encode(['success' => true, 'data' => $result]);
    exit;
}

// Update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'error' => 'No data provided']);
        exit;
    }
    
    $conn = getDB();
    $updated = 0;
    
    foreach ($data as $key => $value) {
        // Check if setting exists
        $existing = getRow("SELECT id FROM settings WHERE setting_key = ?", [$key]);
        
        if ($existing) {
            $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->bind_param("ss", $value, $key);
            $stmt->execute();
            $updated++;
        } else {
            $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
            $stmt->bind_param("ss", $key, $value);
            $stmt->execute();
            $updated++;
        }
    }
    
    if ($updated > 0) {
        echo json_encode(['success' => true, 'message' => "$updated settings updated"]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No settings were updated']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
