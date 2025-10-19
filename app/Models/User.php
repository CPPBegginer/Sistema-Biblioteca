<?php
namespace App\Models;

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }

    public function getAuthors() {
        $sql = "SELECT * FROM {$this->table} WHERE role = 'author'";
        return $this->db->fetchAll($sql);
    }

    public function getReaders() {
        $sql = "SELECT * FROM {$this->table} WHERE role = 'reader'";
        return $this->db->fetchAll($sql);
    }
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return $result['count'] > 0;
    }
}