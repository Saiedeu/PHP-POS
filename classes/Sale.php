<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/Client.php';

class Sale {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll($startDate = null, $endDate = null, $clientId = null) {
        $sql = "SELECT s.*, 
                       (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as item_count
                FROM sales s WHERE 1=1";
        $params = [];
        
        if ($startDate) {
            $sql .= " AND s.sale_date >= ?";
            $params[] = $startDate;
        }
        
        if ($endDate) {
            $sql .= " AND s.sale_date <= ?";
            $params[] = $endDate;
        }
        
        if ($clientId) {
            $sql .= " AND s.client_id = ?";
            $params[] = $clientId;
        }
        
        $sql .= " ORDER BY s.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getById($id) {
        return $this->db->fetch("SELECT * FROM sales WHERE id = ?", [$id]);
    }
    
    public function getByInvoiceNumber($invoiceNumber) {
        return $this->db->fetch("SELECT * FROM sales WHERE invoice_number = ?", [$invoiceNumber]);
    }
    
    public function getWithItems($id) {
        $sale = $this->getById($id);
        if ($sale) {
            $sale['items'] = $this->getItems($id);
        }
        return $sale;
    }
    
    public function getItems($saleId) {
        return $this->db->fetchAll(
            "SELECT * FROM sale_items WHERE sale_id = ? ORDER BY id ASC",
            [$saleId]
        );
    }
    
    public function create($data) {
        $this->db->beginTransaction();
        
        try {
            $invoiceNumber = $this->generateInvoiceNumber();
            
            $saleId = $this->db->insert('sales', [
                'invoice_number' => $invoiceNumber,
                'client_id' => $data['client_id'] ?? null,
                'client_name' => $data['client_name'] ?? 'Walk-in Customer',
                'cashier_name' => $data['cashier_name'] ?? 'Admin',
                'subtotal' => $data['subtotal'],
                'discount_type' => $data['discount_type'] ?? 'fixed',
                'discount_amount' => $data['discount_amount'] ?? 0,
                'discount_value' => $data['discount_value'] ?? 0,
                'total' => $data['total'],
                'payment_method' => $data['payment_method'] ?? 'cash',
                'sale_date' => $data['sale_date'] ?? date('Y-m-d')
            ]);
            
            $productClass = new Product();
            
            foreach ($data['items'] as $item) {
                $this->db->insert('sale_items', [
                    'sale_id' => $saleId,
                    'product_id' => $item['product_id'] ?? null,
                    'product_code' => $item['code'],
                    'product_name' => $item['name'],
                    'unit' => $item['unit'] ?? 'PCS',
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total']
                ]);
                
                if (isset($item['product_id'])) {
                    $productClass->updateStock($item['product_id'], $item['quantity'], 'subtract');
                }
            }
            
            if ($data['payment_method'] === 'credit' && isset($data['client_id'])) {
                $clientClass = new Client();
                $clientClass->updateBalance($data['client_id'], $data['total'], 'add');
            }
            
            $this->db->commit();
            
            return [
                'id' => $saleId,
                'invoice_number' => $invoiceNumber
            ];
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function generateInvoiceNumber() {
        $year = date('Y');
        $result = $this->db->fetch(
            "SELECT COUNT(*) + 1 as next_num FROM sales WHERE YEAR(created_at) = ?",
            [$year]
        );
        $nextNum = $result['next_num'] ?? 1;
        return 'AMT' . $year . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
    
    public function getReport($startDate, $endDate) {
        $summary = $this->db->fetch(
            "SELECT 
                COUNT(*) as total_transactions,
                SUM(total) as total_sales,
                AVG(total) as average_sale,
                SUM(discount_value) as total_discounts
             FROM sales 
             WHERE sale_date BETWEEN ? AND ?",
            [$startDate, $endDate]
        );
        
        $dailySales = $this->db->fetchAll(
            "SELECT sale_date, 
                    COUNT(*) as transactions,
                    SUM(total) as total
             FROM sales 
             WHERE sale_date BETWEEN ? AND ?
             GROUP BY sale_date
             ORDER BY sale_date ASC",
            [$startDate, $endDate]
        );
        
        $paymentMethods = $this->db->fetchAll(
            "SELECT payment_method, 
                    COUNT(*) as count,
                    SUM(total) as total
             FROM sales 
             WHERE sale_date BETWEEN ? AND ?
             GROUP BY payment_method",
            [$startDate, $endDate]
        );
        
        $topProducts = $this->db->fetchAll(
            "SELECT si.product_name,
                    SUM(si.quantity) as total_qty,
                    SUM(si.total) as total_amount
             FROM sale_items si
             JOIN sales s ON si.sale_id = s.id
             WHERE s.sale_date BETWEEN ? AND ?
             GROUP BY si.product_name
             ORDER BY total_amount DESC
             LIMIT 10",
            [$startDate, $endDate]
        );
        
        return [
            'summary' => $summary,
            'daily_sales' => $dailySales,
            'payment_methods' => $paymentMethods,
            'top_products' => $topProducts
        ];
    }
    
    public function getTodaySales() {
        $today = date('Y-m-d');
        return $this->db->fetch(
            "SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as total 
             FROM sales WHERE sale_date = ?",
            [$today]
        );
    }
}
