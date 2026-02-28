<?php
/**
 * Clients API
 */
require_once '../db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'all';

if ($action === 'all') {
    $clients = getRows("SELECT * FROM clients ORDER BY name ASC");
    echo json_encode(['success' => true, 'data' => $clients]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['name']) || !isset($data['email'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    
    $conn = getDB();
    $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, address, notes) VALUES (?, ?, ?, ?, ?)");
    
    $phone = $data['phone'] ?? '';
    $address = $data['address'] ?? '';
    $notes = $data['notes'] ?? '';
    
    $stmt->bind_param("sssss", $data['name'], $data['email'], $phone, $address, $notes);
    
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
    $stmt = $conn->prepare("UPDATE clients SET name=?, email=?, phone=?, address=?, notes=? WHERE id=?");
    
    $stmt->bind_param("sssssi", 
        $data['name'], 
        $data['email'], 
        $data['phone'], 
        $data['address'], 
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
    
    if (executeUpdate("DELETE FROM clients WHERE id = ?", [$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request']);
