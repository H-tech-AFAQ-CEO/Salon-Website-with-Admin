<?php
/**
 * Appointments API
 */
require_once '../db.php';
require_once '../auth.php';

// Set content type
header('Content-Type: application/json');

// Check if user is logged in for admin actions
$action = $_GET['action'] ?? 'all';

if ($action === 'stats') {
    // Get appointment statistics
    $conn = getDB();
    if (!$conn) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed']);
        exit;
    }
    
    $stats = [
        'total' => 0,
        'clients' => 0,
        'revenue' => 0,
        'pending' => 0
    ];
    
    // Total appointments
    $result = $conn->query("SELECT COUNT(*) as count FROM appointments");
    if ($result) $stats['total'] = $result->fetch_assoc()['count'] ?? 0;
    
    // Unique clients
    $result = $conn->query("SELECT COUNT(DISTINCT client_email) as count FROM appointments");
    if ($result) $stats['clients'] = $result->fetch_assoc()['count'] ?? 0;
    
    // Total revenue (completed appointments)
    $result = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM appointments WHERE status = 'completed'");
    if ($result) $stats['revenue'] = $result->fetch_assoc()['total'] ?? 0;
    
    // Pending appointments
    $result = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'");
    if ($result) $stats['pending'] = $result->fetch_assoc()['count'] ?? 0;
    
    echo json_encode(['success' => true, 'data' => $stats]);
    exit;
}

if ($action === 'all') {
    // Get all appointments
    $appointments = getRows("SELECT * FROM appointments ORDER BY date DESC, time DESC");
    echo json_encode(['success' => true, 'data' => $appointments]);
    exit;
}

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['client_name']) || !isset($data['service']) || !isset($data['date']) || !isset($data['time'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("INSERT INTO appointments (client_name, client_email, client_phone, service, date, time, amount, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $status = $data['status'] ?? 'pending';
    $amount = $data['amount'] ?? 0;
    $notes = $data['notes'] ?? '';
    
    $stmt->bind_param("sssssdss", 
        $data['client_name'],
        $data['client_email'],
        $data['client_phone'],
        $data['service'],
        $data['date'],
        $data['time'],
        $amount,
        $status,
        $notes
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit;
}

if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = intval($_GET['id']);
    $data = json_decode(file_get_contents('php://input'), true);
    
    $conn = getDB();
    $stmt = $conn->prepare("UPDATE appointments SET client_name=?, client_email=?, client_phone=?, service=?, date=?, time=?, amount=?, status=?, notes=? WHERE id=?");
    
    $stmt->bind_param("sssssdssi", 
        $data['client_name'],
        $data['client_email'],
        $data['client_phone'],
        $data['service'],
        $data['date'],
        $data['time'],
        $data['amount'],
        $data['status'],
        $data['notes'],
        $id
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit;
}

if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = intval($_GET['id']);
    
    if (executeUpdate("DELETE FROM appointments WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

if ($action === 'confirm' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if (executeUpdate("UPDATE appointments SET status = 'confirmed' WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to confirm']);
    }
    exit;
}

if ($action === 'complete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if (executeUpdate("UPDATE appointments SET status = 'completed' WHERE id = ?", [$id])) {
        // Update client visit count
        $apt = getRow("SELECT client_email FROM appointments WHERE id = ?", [$id]);
        if ($apt && $apt['client_email']) {
            executeUpdate("UPDATE clients SET total_visits = total_visits + 1, last_visit = CURDATE() WHERE email = ?", [$apt['client_email']]);
        }
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to complete']);
    }
    exit;
}

// Default response
echo json_encode(['success' => false, 'error' => 'Invalid request']);
