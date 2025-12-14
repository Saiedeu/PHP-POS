<?php
require_once __DIR__ . '/../classes/Setting.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$setting = new Setting();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get':
            $data = $setting->getAll();
            jsonResponse(true, $data);
            break;
            
        case 'save':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $setting->setMultiple($data);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'business':
            $data = $setting->getBusinessInfo();
            jsonResponse(true, $data);
            break;
            
        case 'save_business':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $setting->saveBusinessInfo($data);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'categories':
            $data = $setting->getCategories();
            jsonResponse(true, $data);
            break;
            
        case 'add_category':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $setting->addCategory($data['name'], $data['description'] ?? null);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update_category':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $setting->updateCategory($data['id'], $data['name'], $data['description'] ?? null);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'delete_category':
            requireAuth();
            $id = $_GET['id'] ?? '';
            if (!$id) {
                jsonResponse(false, null, 'Category ID required');
            }
            $setting->deleteCategory($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'upload_logo':
            requireAuth();
            if (!isset($_FILES['logo'])) {
                jsonResponse(false, null, 'Logo file required');
            }
            $filename = $setting->uploadLogo($_FILES['logo']);
            jsonResponse(true, ['filename' => $filename]);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
