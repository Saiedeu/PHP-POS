<?php
require_once __DIR__ . '/../includes/config.php';

class Delivery {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($search = '', $status = '') {
        $sql = "SELECT d.*, c.name as client_name,
                       (SELECT COUNT(*) FROM delivery_items WHERE delivery_id = d.id) as item_count
                FROM deliveries d
                LEFT JOIN clients c ON d.client_id = c.id
                WHERE 1=1";
        $params = [];
        
        if ($search) {
            $sql .= " AND (d.delivery_number LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        if ($status) {
            $sql .= " AND d.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY d.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        return $this->db->fetch(
            "SELECT d.*, c.name as client_name, c.email as client_email,
                    c.phone as client_phone, c.address as client_address
             FROM deliveries d
             LEFT JOIN clients c ON d.client_id = c.id
             WHERE d.id = ?",
            [$id]
        );
    }
    
    public function getWithItems($id) {
        $delivery = $this->getById($id);
        if ($delivery) {
            $delivery['items'] = $this->getItems($id);
        }
        return $delivery;
    }
    
    public function getItems($deliveryId) {
        return $this->db->fetchAll(
            "SELECT * FROM delivery_items WHERE delivery_id = ? ORDER BY id ASC",
            [$deliveryId]
        );
    }
    
    public function create($data) {
        $this->db->beginTransaction();
        
        try {
            $deliveryNumber = $this->generateDeliveryNumber();
            
            $deliveryId = $this->db->insert('deliveries', [
                'delivery_number' => $deliveryNumber,
                'client_id' => $data['client_id'] ?? null,
                'sale_id' => $data['sale_id'] ?? null,
                'quotation_id' => $data['quotation_id'] ?? null,
                'delivery_date' => $data['delivery_date'] ?? date('Y-m-d'),
                'delivery_address' => $data['delivery_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'pending'
            ]);
            
            foreach ($data['items'] as $item) {
                $this->db->insert('delivery_items', [
                    'delivery_id' => $deliveryId,
                    'product_id' => $item['product_id'] ?? null,
                    'product_code' => $item['code'],
                    'product_name' => $item['name'],
                    'unit' => $item['unit'] ?? 'PCS',
                    'quantity' => $item['quantity']
                ]);
            }
            
            $this->db->commit();
            
            return [
                'id' => $deliveryId,
                'delivery_number' => $deliveryNumber
            ];
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function update($id, $data) {
        return $this->db->update('deliveries', [
            'client_id' => $data['client_id'] ?? null,
            'delivery_date' => $data['delivery_date'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? null,
            'notes' => $data['notes'] ?? null
        ], 'id = ?', [$id]);
    }
    
    public function updateStatus($id, $status) {
        $updateData = ['status' => $status];
        
        if ($status === 'delivered') {
            $updateData['delivered_at'] = date('Y-m-d H:i:s');
        }
        
        return $this->db->update('deliveries', $updateData, 'id = ?', [$id]);
    }
    
    public function delete($id) {
        $this->db->beginTransaction();
        try {
            $this->db->delete('delivery_items', 'delivery_id = ?', [$id]);
            $this->db->delete('deliveries', 'id = ?', [$id]);
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function getPending() {
        return $this->db->fetchAll(
            "SELECT d.*, c.name as client_name
             FROM deliveries d
             LEFT JOIN clients c ON d.client_id = c.id
             WHERE d.status = 'pending'
             ORDER BY d.delivery_date ASC"
        );
    }
    
    private function generateDeliveryNumber() {
        $year = date('Y');
        $result = $this->db->fetch(
            "SELECT COUNT(*) + 1 as next_num FROM deliveries WHERE YEAR(created_at) = ?",
            [$year]
        );
        $nextNum = $result['next_num'] ?? 1;
        return 'DN' . $year . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
