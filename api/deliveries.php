<?php
require_once __DIR__ . '/../classes/Delivery.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$delivery = new Delivery();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';
            $data = $delivery->getAll($search, $status);
            jsonResponse(true, $data);
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Delivery ID required');
            }
            $data = $delivery->getWithItems($id);
            jsonResponse(true, $data);
            break;
            
        case 'create':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $delivery->create($data);
            jsonResponse(true, $result);
            break;
            
        case 'update':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            if (!$id) {
                jsonResponse(false, null, 'Delivery ID required');
            }
            $delivery->update($id, $data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update_status':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            $status = $data['status'] ?? null;
            if (!$id || !$status) {
                jsonResponse(false, null, 'Delivery ID and status required');
            }
            $delivery->updateStatus($id, $status);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'delete':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Delivery ID required');
            }
            $delivery->delete($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'pending':
            $data = $delivery->getPending();
            jsonResponse(true, $data);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
