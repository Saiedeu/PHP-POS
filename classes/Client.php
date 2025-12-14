<?php
require_once __DIR__ . '/../includes/config.php';

class Client {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($search = '', $type = '') {
        $sql = "SELECT * FROM clients WHERE 1=1";
        $params = [];
        
        if ($search) {
            $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        if ($type) {
            $sql .= " AND client_type = ?";
            $params[] = $type;
        }
        
        $sql .= " ORDER BY name ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT * FROM clients WHERE id = ?", [$id]);
    }
    
    public function getByName($name) {
        return $this->db->fetch("SELECT * FROM clients WHERE name = ?", [$name]);
    }
    
    public function create($data) {
        return $this->db->insert('clients', [
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'client_type' => $data['client_type'] ?? 'retail',
            'balance' => $data['balance'] ?? 0
        ]);
    }
    
    public function update($id, $data) {
        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'client_type' => $data['client_type'] ?? 'retail'
        ];
        
        if (isset($data['balance'])) {
            $updateData['balance'] = $data['balance'];
        }
        
        return $this->db->update('clients', $updateData, 'id = ?', [$id]);
    }
    
    public function delete($id) {
        return $this->db->delete('clients', 'id = ?', [$id]);
    }
    
    public function updateBalance($id, $amount, $operation = 'add') {
        $operator = $operation === 'add' ? '+' : '-';
        return $this->db->query(
            "UPDATE clients SET balance = balance {$operator} ? WHERE id = ?",
            [$amount, $id]
        );
    }
    
    public function getPurchaseHistory($id) {
        return $this->db->fetchAll(
            "SELECT s.*, 
                    (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as item_count
             FROM sales s 
             WHERE s.client_id = ? 
             ORDER BY s.created_at DESC",
            [$id]
        );
    }
    
    public function getWithBalance() {
        return $this->db->fetchAll(
            "SELECT * FROM clients WHERE balance > 0 ORDER BY balance DESC"
        );
    }
    
    public function getTotalOutstanding() {
        $result = $this->db->fetch("SELECT SUM(balance) as total FROM clients WHERE balance > 0");
        return $result['total'] ?? 0;
    }
}
