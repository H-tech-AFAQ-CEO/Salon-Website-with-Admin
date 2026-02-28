<?php
/**
 * Services API
 */
require_once '../db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'all';

if ($action === 'all') {
    $services = getRows("SELECT * FROM services WHERE status = 'active' ORDER BY display_order ASC, name ASC");
    echo json_encode(['success' => true, 'data' => $services]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['name']) || !isset($data['category']) || !isset($data['price'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("INSERT INTO services (name, category, description, price, duration, image, status, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $description = $data['description'] ?? '';
    $image = $data['image'] ?? '';
    $status = $data['status'] ?? 'active';
    $display_order = $data['display_order'] ?? 0;
    
    $stmt->bind_param("sssdsisi", 
        $data['name'], 
        $data['category'], 
        $description, 
        $data['price'], 
        $data['duration'],
        $image,
        $status,
        $display_order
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
    $stmt = $conn->prepare("UPDATE services SET name=?, category=?, description=?, price=?, duration=?, image=?, status=?, display_order=? WHERE id=?");
    
    $stmt->bind_param("sssdsisii", 
        $data['name'], 
        $data['category'], 
        $data['description'], 
        $data['price'], 
        $data['duration'],
        $data['image'],
        $data['status'],
        $data['display_order'],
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
    
    if (executeUpdate("DELETE FROM services WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
