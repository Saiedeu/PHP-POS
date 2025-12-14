<?php
require_once __DIR__ . '/../classes/Product.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$product = new Product();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'list':
            $search = $_GET['search'] ?? '';
            $category = $_GET['category'] ?? '';
            $status = $_GET['status'] ?? '';
            $data = $product->getAll($search, $category, $status);
            jsonResponse(true, $data);
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Product ID required');
            }
            $data = $product->getById($id);
            jsonResponse(true, $data);
            break;
            
        case 'add':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $product->create($data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            if (!$id) {
                jsonResponse(false, null, 'Product ID required');
            }
            $product->update($id, $data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'delete':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Product ID required');
            }
            $product->delete($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'upload_image':
            requireAuth();
            $id = $_POST['id'] ?? '';
            if (!$id || !isset($_FILES['image'])) {
                jsonResponse(false, null, 'Product ID and image required');
            }
            $filename = $product->uploadImage($id, $_FILES['image']);
            jsonResponse(true, ['filename' => $filename]);
            break;
            
        case 'low_stock':
            $data = $product->getLowStock();
            jsonResponse(true, $data);
            break;
            
        case 'out_of_stock':
            $data = $product->getOutOfStock();
            jsonResponse(true, $data);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
