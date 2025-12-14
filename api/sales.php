<?php
require_once __DIR__ . '/../classes/Sale.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$sale = new Sale();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $sale->create($data);
            jsonResponse(true, $result);
            break;
            
        case 'list':
            $startDate = $_GET['start_date'] ?? null;
            $endDate = $_GET['end_date'] ?? null;
            $clientId = $_GET['client_id'] ?? null;
            $data = $sale->getAll($startDate, $endDate, $clientId);
            jsonResponse(true, $data);
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Sale ID required');
            }
            $data = $sale->getWithItems($id);
            jsonResponse(true, $data);
            break;
            
        case 'items':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Sale ID required');
            }
            $data = $sale->getItems($id);
            jsonResponse(true, $data);
            break;
            
        case 'report':
            $startDate = $_GET['start_date'] ?? date('Y-m-01');
            $endDate = $_GET['end_date'] ?? date('Y-m-d');
            $data = $sale->getReport($startDate, $endDate);
            jsonResponse(true, $data);
            break;
            
        case 'today':
            $data = $sale->getTodaySales();
            jsonResponse(true, $data);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
