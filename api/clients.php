<?php
require_once __DIR__ . '/../classes/Client.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$client = new Client();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            $search = $_GET['search'] ?? '';
            $type = $_GET['type'] ?? '';
            $data = $client->getAll($search, $type);
            jsonResponse(true, $data);
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Client ID required');
            }
            $data = $client->getById($id);
            jsonResponse(true, $data);
            break;
            
        case 'add':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $client->create($data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            if (!$id) {
                jsonResponse(false, null, 'Client ID required');
            }
            $client->update($id, $data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'delete':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Client ID required');
            }
            $client->delete($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'history':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Client ID required');
            }
            $data = $client->getPurchaseHistory($id);
            jsonResponse(true, $data);
            break;
            
        case 'with_balance':
            $data = $client->getWithBalance();
            jsonResponse(true, $data);
            break;
            
        case 'update_balance':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            $amount = $data['amount'] ?? 0;
            $operation = $data['operation'] ?? 'subtract';
            if (!$id) {
                jsonResponse(false, null, 'Client ID required');
            }
            $client->updateBalance($id, $amount, $operation);
            jsonResponse(true, ['success' => true]);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
