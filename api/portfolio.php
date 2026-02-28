<?php
/**
 * Portfolio API
 */
require_once '../db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'all';

if ($action === 'all') {
    $portfolio = getRows("SELECT * FROM portfolio WHERE status = 'active' ORDER BY display_order ASC, id DESC");
    echo json_encode(['success' => true, 'data' => $portfolio]);
    exit;
}

if ($action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['category']) || !isset($data['image'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("INSERT INTO portfolio (title, category, description, image, alt_text, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $title = $data['title'] ?? '';
    $description = $data['description'] ?? '';
    $alt_text = $data['alt_text'] ?? '';
    $display_order = $data['display_order'] ?? 0;
    $status = $data['status'] ?? 'active';
    
    $stmt->bind_param("sssssis", 
        $title, 
        $data['category'], 
        $description, 
        $data['image'],
        $alt_text,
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

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id']) || !isset($data['category'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("UPDATE portfolio SET title=?, category=?, description=?, image=?, alt_text=?, display_order=?, status=? WHERE id=?");
    
    $image = $data['image'] ?? '';
    $alt_text = $data['alt_text'] ?? '';
    $display_order = $data['display_order'] ?? 0;
    $status = $data['status'] ?? 'active';
    
    $stmt->bind_param("sssssisi", 
        $data['title'], 
        $data['category'], 
        $data['description'], 
        $image,
        $alt_text,
        $display_order,
        $status,
        $data['id']
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit;
}

if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = intval($_GET['id']);
    $data = json_decode(file_get_contents('php://input'), true);
    
    $conn = getDB();
    $stmt = $conn->prepare("UPDATE portfolio SET title=?, category=?, description=?, alt_text=?, display_order=?, status=? WHERE id=?");
    
    $stmt->bind_param("sssssii", 
        $data['title'], 
        $data['category'], 
        $data['description'], 
        $data['alt_text'],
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
    
    if (executeUpdate("DELETE FROM portfolio WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
