<?php
require_once __DIR__ . '/../classes/Quotation.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$quotation = new Quotation();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';
            $data = $quotation->getAll($search, $status);
            jsonResponse(true, $data);
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Quotation ID required');
            }
            $data = $quotation->getWithItems($id);
            jsonResponse(true, $data);
            break;
            
        case 'create':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $quotation->create($data);
            jsonResponse(true, $result);
            break;
            
        case 'update':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            if (!$id) {
                jsonResponse(false, null, 'Quotation ID required');
            }
            $quotation->update($id, $data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update_status':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            $status = $data['status'] ?? null;
            if (!$id || !$status) {
                jsonResponse(false, null, 'Quotation ID and status required');
            }
            $quotation->updateStatus($id, $status);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'delete':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Quotation ID required');
            }
            $quotation->delete($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'convert':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Quotation ID required');
            }
            $result = $quotation->convertToSale($id);
            jsonResponse(true, $result);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
