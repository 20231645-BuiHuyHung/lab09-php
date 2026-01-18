<?php
/**
 * Book Model
 * Xử lý database operations cho Books
 */
class BookModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection('library');
    }
    
    /**
     * Lấy tất cả books
     */
    public function all() {
        $stmt = $this->db->query("SELECT * FROM books ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    /**
     * Tìm book theo ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Kiểm tra ISBN đã tồn tại chưa
     */
    public function isIsbnExists($isbn, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM books WHERE isbn = ? AND id != ?");
            $stmt->execute([$isbn, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM books WHERE isbn = ?");
            $stmt->execute([$isbn]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    /**
     * Tạo book mới
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO books (isbn, title, author, category, quantity) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['isbn'],
            $data['title'],
            $data['author'],
            $data['category'] ?? null,
            $data['quantity'] ?? 1
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Cập nhật book
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE books 
            SET isbn = ?, title = ?, author = ?, category = ?, quantity = ? 
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['isbn'],
            $data['title'],
            $data['author'],
            $data['category'] ?? null,
            $data['quantity'] ?? 1,
            $id
        ]);
    }
    
    /**
     * Xóa book
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Tìm kiếm books
     */
    public function search($keyword) {
        $stmt = $this->db->prepare("
            SELECT * FROM books 
            WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? OR category LIKE ?
            ORDER BY created_at DESC
        ");
        $searchTerm = "%{$keyword}%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}