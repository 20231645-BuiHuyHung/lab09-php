<?php
/**
 * Member Model
 * Xử lý database operations cho Members
 */
class MemberModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection('library');
    }
    
    /**
     * Lấy tất cả members
     */
    public function all() {
        $stmt = $this->db->query("SELECT * FROM members ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    /**
     * Tìm member theo ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Kiểm tra member_code đã tồn tại chưa
     */
    public function isCodeExists($code, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM members WHERE member_code = ? AND id != ?");
            $stmt->execute([$code, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM members WHERE member_code = ?");
            $stmt->execute([$code]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Kiểm tra email đã tồn tại chưa
     */
    public function isEmailExists($email, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM members WHERE email = ? AND id != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM members WHERE email = ?");
            $stmt->execute([$email]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Tạo member mới
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO members (member_code, full_name, email, phone) 
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['member_code'],
            $data['full_name'],
            $data['email'],
            $data['phone'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Cập nhật member
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE members 
            SET member_code = ?, full_name = ?, email = ?, phone = ? 
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['member_code'],
            $data['full_name'],
            $data['email'],
            $data['phone'] ?? null,
            $id
        ]);
    }
    
    /**
     * Xóa member
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM members WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Tìm kiếm members
     */
    public function search($keyword) {
        $stmt = $this->db->prepare("
            SELECT * FROM members 
            WHERE full_name LIKE ? OR email LIKE ? OR member_code LIKE ? OR phone LIKE ?
            ORDER BY created_at DESC
        ");
        $searchTerm = "%{$keyword}%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}