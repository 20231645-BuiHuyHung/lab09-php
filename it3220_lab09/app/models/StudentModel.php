<?php
/**
 * Student Model
 * Xử lý tất cả database operations cho Students
 */
class StudentModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection('student');
    }
    
    /**
     * Lấy tất cả students
     */
    public function all() {
        $stmt = $this->db->query("SELECT * FROM students ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    /**
     * Tìm student theo ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Kiểm tra code đã tồn tại chưa
     */
    public function isCodeExists($code, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM students WHERE code = ? AND id != ?");
            $stmt->execute([$code, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM students WHERE code = ?");
            $stmt->execute([$code]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Kiểm tra email đã tồn tại chưa
     */
    public function isEmailExists($email, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM students WHERE email = ? AND id != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Tạo student mới
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO students (code, full_name, email, dob) 
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['code'],
            $data['full_name'],
            $data['email'],
            $data['dob'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Cập nhật student
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE students 
            SET code = ?, full_name = ?, email = ?, dob = ? 
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['code'],
            $data['full_name'],
            $data['email'],
            $data['dob'] ?? null,
            $id
        ]);
    }
    
    /**
     * Xóa student
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Tìm kiếm students
     */
    public function search($keyword) {
        $stmt = $this->db->prepare("
            SELECT * FROM students 
            WHERE full_name LIKE ? OR email LIKE ? OR code LIKE ?
            ORDER BY created_at DESC
        ");
        $searchTerm = "%{$keyword}%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}