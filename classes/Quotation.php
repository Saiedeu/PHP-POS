<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/Sale.php';

class Quotation {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($search = '', $status = '') {
        $sql = "SELECT q.*, c.name as client_name,
                       (SELECT COUNT(*) FROM quotation_items WHERE quotation_id = q.id) as item_count
                FROM quotations q
                LEFT JOIN clients c ON q.client_id = c.id
                WHERE 1=1";
        $params = [];
        
        if ($search) {
            $sql .= " AND (q.quotation_number LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        if ($status) {
            $sql .= " AND q.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY q.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        return $this->db->fetch(
            "SELECT q.*, c.name as client_name, c.email as client_email, 
                    c.phone as client_phone, c.address as client_address
             FROM quotations q
             LEFT JOIN clients c ON q.client_id = c.id
             WHERE q.id = ?",
            [$id]
        );
    }
    
    public function getWithItems($id) {
        $quotation = $this->getById($id);
        if ($quotation) {
            $quotation['items'] = $this->getItems($id);
        }
        return $quotation;
    }
    
    public function getItems($quotationId) {
        return $this->db->fetchAll(
            "SELECT * FROM quotation_items WHERE quotation_id = ? ORDER BY id ASC",
            [$quotationId]
        );
    }
    
    public function create($data) {
        $this->db->beginTransaction();
        
        try {
            $quotationNumber = $this->generateQuotationNumber();
            
            $quotationId = $this->db->insert('quotations', [
                'quotation_number' => $quotationNumber,
                'client_id' => $data['client_id'] ?? null,
                'subtotal' => $data['subtotal'],
                'discount_type' => $data['discount_type'] ?? 'fixed',
                'discount_amount' => $data['discount_amount'] ?? 0,
                'discount_value' => $data['discount_value'] ?? 0,
                'total' => $data['total'],
                'valid_until' => $data['valid_until'] ?? date('Y-m-d', strtotime('+30 days')),
                'notes' => $data['notes'] ?? null,
                'status' => 'pending'
            ]);
            
            foreach ($data['items'] as $item) {
                $this->db->insert('quotation_items', [
                    'quotation_id' => $quotationId,
                    'product_id' => $item['product_id'] ?? null,
                    'product_code' => $item['code'],
                    'product_name' => $item['name'],
                    'unit' => $item['unit'] ?? 'PCS',
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total']
                ]);
            }
            
            $this->db->commit();
            
            return [
                'id' => $quotationId,
                'quotation_number' => $quotationNumber
            ];
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function update($id, $data) {
        return $this->db->update('quotations', [
            'client_id' => $data['client_id'] ?? null,
            'subtotal' => $data['subtotal'],
            'discount_type' => $data['discount_type'] ?? 'fixed',
            'discount_amount' => $data['discount_amount'] ?? 0,
            'discount_value' => $data['discount_value'] ?? 0,
            'total' => $data['total'],
            'valid_until' => $data['valid_until'] ?? null,
            'notes' => $data['notes'] ?? null
        ], 'id = ?', [$id]);
    }
    
    public function updateStatus($id, $status) {
        return $this->db->update('quotations', ['status' => $status], 'id = ?', [$id]);
    }
    
    public function delete($id) {
        $this->db->beginTransaction();
        try {
            $this->db->delete('quotation_items', 'quotation_id = ?', [$id]);
            $this->db->delete('quotations', 'id = ?', [$id]);
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function convertToSale($id) {
        $quotation = $this->getWithItems($id);
        if (!$quotation) {
            throw new Exception('Quotation not found');
        }
        
        $saleClass = new Sale();
        $saleData = [
            'client_id' => $quotation['client_id'],
            'client_name' => $quotation['client_name'],
            'subtotal' => $quotation['subtotal'],
            'discount_type' => $quotation['discount_type'],
            'discount_amount' => $quotation['discount_amount'],
            'discount_value' => $quotation['discount_value'],
            'total' => $quotation['total'],
            'payment_method' => 'cash',
            'items' => array_map(function($item) {
                return [
                    'product_id' => $item['product_id'],
                    'code' => $item['product_code'],
                    'name' => $item['product_name'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total']
                ];
            }, $quotation['items'])
        ];
        
        $result = $saleClass->create($saleData);
        $this->updateStatus($id, 'converted');
        
        return $result;
    }
    
    private function generateQuotationNumber() {
        $year = date('Y');
        $result = $this->db->fetch(
            "SELECT COUNT(*) + 1 as next_num FROM quotations WHERE YEAR(created_at) = ?",
            [$year]
        );
        $nextNum = $result['next_num'] ?? 1;
        return 'QT' . $year . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}
