<?php
require_once __DIR__ . '/../includes/config.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($search = '', $category = '', $status = '') {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $params = [];
        
        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.code LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        
        if ($category) {
            $sql .= " AND c.name = ?";
            $params[] = $category;
        }
        
        if ($status === 'in-stock') {
            $sql .= " AND p.stock > p.min_stock";
        } elseif ($status === 'low-stock') {
            $sql .= " AND p.stock > 0 AND p.stock <= p.min_stock";
        } elseif ($status === 'out-of-stock') {
            $sql .= " AND p.stock = 0";
        }
        
        $sql .= " ORDER BY p.name ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        return $this->db->fetch(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.id = ?",
            [$id]
        );
    }
    
    public function getByCode($code) {
        return $this->db->fetch(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.code = ?",
            [$code]
        );
    }
    
    public function create($data) {
        $categoryId = $this->getCategoryId($data['category'] ?? 'Other');
        
        return $this->db->insert('products', [
            'code' => $data['code'],
            'name' => $data['name'],
            'unit' => $data['unit'] ?? 'PCS',
            'category_id' => $categoryId,
            'cost_price' => $data['cost_price'] ?? 0,
            'selling_price' => $data['selling_price'],
            'stock' => $data['stock'] ?? 0,
            'min_stock' => $data['min_stock'] ?? 5,
            'image' => $data['image'] ?? null
        ]);
    }
    
    public function update($id, $data) {
        $categoryId = $this->getCategoryId($data['category'] ?? 'Other');
        
        return $this->db->update('products', [
            'code' => $data['code'],
            'name' => $data['name'],
            'unit' => $data['unit'] ?? 'PCS',
            'category_id' => $categoryId,
            'cost_price' => $data['cost_price'] ?? 0,
            'selling_price' => $data['selling_price'],
            'stock' => $data['stock'] ?? 0,
            'min_stock' => $data['min_stock'] ?? 5
        ], 'id = ?', [$id]);
    }
    
    public function delete($id) {
        return $this->db->delete('products', 'id = ?', [$id]);
    }
    
    public function updateStock($id, $quantity, $operation = 'subtract') {
        $operator = $operation === 'add' ? '+' : '-';
        return $this->db->query(
            "UPDATE products SET stock = stock {$operator} ? WHERE id = ?",
            [$quantity, $id]
        );
    }
    
    public function uploadImage($id, $file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception('Invalid file type');
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'product_' . $id . '_' . time() . '.' . $extension;
        $uploadPath = __DIR__ . '/../assets/uploads/product-photos/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $this->db->update('products', ['image' => $filename], 'id = ?', [$id]);
            return $filename;
        }
        
        throw new Exception('Failed to upload image');
    }
    
    private function getCategoryId($categoryName) {
        $category = $this->db->fetch(
            "SELECT id FROM categories WHERE name = ?",
            [$categoryName]
        );
        return $category ? $category['id'] : null;
    }
    
    public function getLowStock($threshold = null) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.stock <= p.min_stock AND p.stock > 0
                ORDER BY p.stock ASC";
        return $this->db->fetchAll($sql);
    }
    
    public function getOutOfStock() {
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.stock = 0"
        );
    }
}
