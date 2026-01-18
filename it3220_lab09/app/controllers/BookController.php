<?php
/**
 * Book Controller
 */
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/BookModel.php';

class BookController extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new BookModel();
    }
    
    public function index() {
        $this->view('books/index', [
            'title' => 'Quản lý Sách'
        ]);
    }
    
    public function api() {
        $action = $this->getQuery('action');
        
        switch ($action) {
            case 'list':
                $this->apiList();
                break;
            case 'create':
                $this->apiCreate();
                break;
            case 'update':
                $this->apiUpdate();
                break;
            case 'delete':
                $this->apiDelete();
                break;
            case 'search':
                $this->apiSearch();
                break;
            default:
                $this->json(['success' => false, 'message' => 'Invalid action'], 400);
        }
    }
    
    private function apiList() {
        try {
            $books = $this->model->all();
            $this->json(['success' => true, 'data' => $books]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiCreate() {
        try {
            $data = [
                'isbn' => $this->getPost('isbn'),
                'title' => $this->getPost('title'),
                'author' => $this->getPost('author'),
                'category' => $this->getPost('category'),
                'quantity' => $this->getPost('quantity', 1)
            ];
            
            $errors = $this->validateBook($data);
            if (!empty($errors)) {
                $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ', 'errors' => $errors], 422);
            }
            
            if ($this->model->isIsbnExists($data['isbn'])) {
                $this->json(['success' => false, 'message' => 'ISBN đã tồn tại', 'errors' => ['isbn' => 'ISBN đã tồn tại']], 422);
            }
            
            $id = $this->model->create($data);
            $book = $this->model->find($id);
            
            $this->json(['success' => true, 'message' => 'Thêm sách thành công', 'data' => $book]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiUpdate() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json(['success' => false, 'message' => 'Sách không tồn tại'], 404);
            }
            
            $data = [
                'isbn' => $this->getPost('isbn'),
                'title' => $this->getPost('title'),
                'author' => $this->getPost('author'),
                'category' => $this->getPost('category'),
                'quantity' => $this->getPost('quantity', 1)
            ];
            
            $errors = $this->validateBook($data);
            if (!empty($errors)) {
                $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ', 'errors' => $errors], 422);
            }
            
            if ($this->model->isIsbnExists($data['isbn'], $id)) {
                $this->json(['success' => false, 'message' => 'ISBN đã tồn tại', 'errors' => ['isbn' => 'ISBN đã tồn tại']], 422);
            }
            
            $this->model->update($id, $data);
            $book = $this->model->find($id);
            
            $this->json(['success' => true, 'message' => 'Cập nhật sách thành công', 'data' => $book]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiDelete() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json(['success' => false, 'message' => 'Sách không tồn tại'], 404);
            }
            
            $this->model->delete($id);
            $this->json(['success' => true, 'message' => 'Xóa sách thành công']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiSearch() {
        try {
            $keyword = $this->getQuery('keyword', '');
            $books = $this->model->search($keyword);
            $this->json(['success' => true, 'data' => $books]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function validateBook($data) {
        $errors = [];
        
        if (empty($data['isbn'])) {
            $errors['isbn'] = 'ISBN không được để trống';
        }
        
        if (empty($data['title'])) {
            $errors['title'] = 'Tên sách không được để trống';
        }
        
        if (empty($data['author'])) {
            $errors['author'] = 'Tác giả không được để trống';
        }
        
        if (!is_numeric($data['quantity']) || $data['quantity'] < 0) {
            $errors['quantity'] = 'Số lượng phải là số nguyên >= 0';
        }
        
        return $errors;
    }
}