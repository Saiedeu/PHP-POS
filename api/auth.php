<?php
require_once __DIR__ . '/../classes/User.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

$user = new User();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'login':
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';
            
            if (!$username || !$password) {
                jsonResponse(false, null, 'Username and password required');
            }
            
            $result = $user->login($username, $password);
            if ($result) {
                jsonResponse(true, $result);
            } else {
                jsonResponse(false, null, 'Invalid username or password');
            }
            break;
            
        case 'logout':
            $user->logout();
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'check':
            if ($user->isLoggedIn()) {
                jsonResponse(true, $user->getCurrentUser());
            } else {
                jsonResponse(false, null, 'Not authenticated');
            }
            break;
            
        case 'users':
            requireAuth();
            if (!$user->isAdmin()) {
                jsonResponse(false, null, 'Admin access required');
            }
            $data = $user->getAll();
            jsonResponse(true, $data);
            break;
            
        case 'add_user':
            requireAuth();
            if (!$user->isAdmin()) {
                jsonResponse(false, null, 'Admin access required');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $user->create($data);
            jsonResponse(true, ['id' => $id]);
            break;
            
        case 'update_user':
            requireAuth();
            if (!$user->isAdmin()) {
                jsonResponse(false, null, 'Admin access required');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $user->update($data['id'], $data);
            jsonResponse(true, ['success' => true]);
            break;
            
        case 'delete_user':
            requireAuth();
            if (!$user->isAdmin()) {
                jsonResponse(false, null, 'Admin access required');
            }
            $id = $_GET['id'] ?? '';
            $user->delete($id);
            jsonResponse(true, ['deleted' => true]);
            break;
            
        case 'change_password':
            requireAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $user->changePassword(
                $_SESSION['user_id'],
                $data['current_password'],
                $data['new_password']
            );
            jsonResponse(true, ['success' => true]);
            break;
            
        default:
            jsonResponse(false, null, 'Invalid action');
    }
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
