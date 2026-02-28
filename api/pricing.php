<?php
/**
 * Pricing API
 */
require_once '../db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'all';

if ($action === 'all') {
    $pricing = getRows("SELECT * FROM pricing WHERE status = 'active' ORDER BY category, display_order ASC");
    echo json_encode(['success' => true, 'data' => $pricing]);
    exit;
}

if ($action === 'categories') {
    $categories = getRows("SELECT DISTINCT category FROM pricing WHERE status = 'active' ORDER BY category");
    echo json_encode(['success' => true, 'data' => $categories]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['category']) || !isset($data['service_name']) || !isset($data['price'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("INSERT INTO pricing (category, service_name, description, price, display_order, status) VALUES (?, ?, ?, ?, ?, ?)");
    
    $description = $data['description'] ?? '';
    $display_order = $data['display_order'] ?? 0;
    $status = $data['status'] ?? 'active';
    
    $stmt->bind_param("sssdii", 
        $data['category'], 
        $data['service_name'], 
        $description, 
        $data['price'],
        $display_order,
        $status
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
    $stmt = $conn->prepare("UPDATE pricing SET category=?, service_name=?, description=?, price=?, display_order=?, status=? WHERE id=?");
    
    $stmt->bind_param("sssdiii", 
        $data['category'], 
        $data['service_name'], 
        $data['description'], 
        $data['price'],
        $data['display_order'],
        $data['status'],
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
    
    if (executeUpdate("DELETE FROM pricing WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
