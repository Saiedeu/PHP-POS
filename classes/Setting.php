<?php
require_once __DIR__ . '/../includes/config.php';

class Setting {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll() {
        $results = $this->db->fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }
    
    public function get($key, $default = null) {
        $result = $this->db->fetch(
            "SELECT setting_value FROM settings WHERE setting_key = ?",
            [$key]
        );
        return $result ? $result['setting_value'] : $default;
    }
    
    public function set($key, $value) {
        $exists = $this->db->fetch(
            "SELECT id FROM settings WHERE setting_key = ?",
            [$key]
        );
        
        if ($exists) {
            return $this->db->update('settings', 
                ['setting_value' => $value], 
                'setting_key = ?', 
                [$key]
            );
        } else {
            return $this->db->insert('settings', [
                'setting_key' => $key,
                'setting_value' => $value
            ]);
        }
    }
    
    public function setMultiple($settings) {
        foreach ($settings as $key => $value) {
            $this->set($key, $value);
        }
        return true;
    }
    
    public function delete($key) {
        return $this->db->delete('settings', 'setting_key = ?', [$key]);
    }
    
    public function getCategories() {
        return $this->db->fetchAll("SELECT * FROM categories ORDER BY name ASC");
    }
    
    public function addCategory($name, $description = null) {
        return $this->db->insert('categories', [
            'name' => $name,
            'description' => $description
        ]);
    }
    
    public function updateCategory($id, $name, $description = null) {
        return $this->db->update('categories', [
            'name' => $name,
            'description' => $description
        ], 'id = ?', [$id]);
    }
    
    public function deleteCategory($id) {
        return $this->db->delete('categories', 'id = ?', [$id]);
    }
    
    public function getBusinessInfo() {
        return [
            'name' => $this->get('business_name', 'AL MISBAH TRADING'),
            'address' => $this->get('business_address', ''),
            'phone' => $this->get('business_phone', ''),
            'email' => $this->get('business_email', ''),
            'website' => $this->get('business_website', ''),
            'tax_number' => $this->get('tax_number', ''),
            'currency' => $this->get('currency', 'QAR'),
            'logo' => $this->get('logo', 'amt-logo.png')
        ];
    }
    
    public function saveBusinessInfo($data) {
        $keys = ['business_name', 'business_address', 'business_phone', 
                 'business_email', 'business_website', 'tax_number', 'currency'];
        
        foreach ($keys as $key) {
            if (isset($data[$key])) {
                $this->set($key, $data[$key]);
            }
        }
        return true;
    }
    
    public function uploadLogo($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception('Invalid file type');
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . $extension;
        $uploadPath = __DIR__ . '/../assets/uploads/logo/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $this->set('logo', $filename);
            return $filename;
        }
        
        throw new Exception('Failed to upload logo');
    }
}
