<?php
require_once __DIR__ . '/../includes/config.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function authenticate($username, $password) {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE username = ?",
            [$username]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    public function login($username, $password) {
        $user = $this->authenticate($username, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            return $user;
        }
        
        return false;
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name'],
            'role' => $_SESSION['role']
        ];
    }
    
    public function getAll() {
        return $this->db->fetchAll(
            "SELECT id, username, full_name, role, created_at FROM users ORDER BY username ASC"
        );
    }
    
    public function getById($id) {
        return $this->db->fetch(
            "SELECT id, username, full_name, role, created_at FROM users WHERE id = ?",
            [$id]
        );
    }
    
    public function create($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $this->db->insert('users', [
            'username' => $data['username'],
            'password' => $hashedPassword,
            'full_name' => $data['full_name'] ?? $data['username'],
            'role' => $data['role'] ?? 'cashier'
        ]);
    }
    
    public function update($id, $data) {
        $updateData = [
            'username' => $data['username'],
            'full_name' => $data['full_name'] ?? $data['username'],
            'role' => $data['role'] ?? 'cashier'
        ];
        
        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->db->update('users', $updateData, 'id = ?', [$id]);
    }
    
    public function changePassword($id, $currentPassword, $newPassword) {
        $user = $this->db->fetch("SELECT password FROM users WHERE id = ?", [$id]);
        
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            throw new Exception('Current password is incorrect');
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->db->update('users', ['password' => $hashedPassword], 'id = ?', [$id]);
    }
    
    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            throw new Exception('Cannot delete your own account');
        }
        return $this->db->delete('users', 'id = ?', [$id]);
    }
    
    public function hasRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
    
    public function isAdmin() {
        return $this->hasRole('admin');
    }
}
