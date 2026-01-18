<?php
/**
 * Student Controller
 */
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/StudentModel.php';

class StudentController extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new StudentModel();
    }
    
    /**
     * Hiển thị trang danh sách
     */
    public function index() {
        $this->view('students/index', [
            'title' => 'Quản lý Sinh viên'
        ]);
    }
    
    /**
     * API xử lý các thao tác CRUD
     */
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
    
    /**
     * API: Lấy danh sách
     */
    private function apiList() {
        try {
            $students = $this->model->all();
            $this->json([
                'success' => true,
                'data' => $students
            ]);
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Tạo mới
     */
    private function apiCreate() {
        try {
            $data = [
                'code' => $this->getPost('code'),
                'full_name' => $this->getPost('full_name'),
                'email' => $this->getPost('email'),
                'dob' => $this->getPost('dob')
            ];
            
            // Validate
            $errors = $this->validate($data);
            if (!empty($errors)) {
                $this->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors' => $errors
                ], 422);
            }
            
            // Kiểm tra trùng
            if ($this->model->isCodeExists($data['code'])) {
                $this->json([
                    'success' => false,
                    'message' => 'Mã sinh viên đã tồn tại',
                    'errors' => ['code' => 'Mã sinh viên đã tồn tại']
                ], 422);
            }
            
            if ($this->model->isEmailExists($data['email'])) {
                $this->json([
                    'success' => false,
                    'message' => 'Email đã tồn tại',
                    'errors' => ['email' => 'Email đã tồn tại']
                ], 422);
            }
            
            $id = $this->model->create($data);
            $student = $this->model->find($id);
            
            $this->json([
                'success' => true,
                'message' => 'Thêm sinh viên thành công',
                'data' => $student
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi khi thêm sinh viên: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật
     */
    private function apiUpdate() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json([
                    'success' => false,
                    'message' => 'Sinh viên không tồn tại'
                ], 404);
            }
            
            $data = [
                'code' => $this->getPost('code'),
                'full_name' => $this->getPost('full_name'),
                'email' => $this->getPost('email'),
                'dob' => $this->getPost('dob')
            ];
            
            // Validate
            $errors = $this->validate($data);
            if (!empty($errors)) {
                $this->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors' => $errors
                ], 422);
            }
            
            // Kiểm tra trùng (loại trừ chính nó)
            if ($this->model->isCodeExists($data['code'], $id)) {
                $this->json([
                    'success' => false,
                    'message' => 'Mã sinh viên đã tồn tại',
                    'errors' => ['code' => 'Mã sinh viên đã tồn tại']
                ], 422);
            }
            
            if ($this->model->isEmailExists($data['email'], $id)) {
                $this->json([
                    'success' => false,
                    'message' => 'Email đã tồn tại',
                    'errors' => ['email' => 'Email đã tồn tại']
                ], 422);
            }
            
            $this->model->update($id, $data);
            $student = $this->model->find($id);
            
            $this->json([
                'success' => true,
                'message' => 'Cập nhật sinh viên thành công',
                'data' => $student
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Xóa
     */
    private function apiDelete() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json([
                    'success' => false,
                    'message' => 'Sinh viên không tồn tại'
                ], 404);
            }
            
            $this->model->delete($id);
            
            $this->json([
                'success' => true,
                'message' => 'Xóa sinh viên thành công'
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi khi xóa: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Tìm kiếm
     */
    private function apiSearch() {
        try {
            $keyword = $this->getQuery('keyword', '');
            $students = $this->model->search($keyword);
            
            $this->json([
                'success' => true,
                'data' => $students
            ]);
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi khi tìm kiếm: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Validate dữ liệu
     */
    private function validate($data) {
        $errors = [];
        
        if (empty($data['code'])) {
            $errors['code'] = 'Mã sinh viên không được để trống';
        }
        
        if (empty($data['full_name'])) {
            $errors['full_name'] = 'Họ tên không được để trống';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email không được để trống';
        } else if (!$this->validateEmail($data['email'])) {
            $errors['email'] = 'Email không đúng định dạng';
        }
        
        if (!empty($data['dob']) && !strtotime($data['dob'])) {
            $errors['dob'] = 'Ngày sinh không hợp lệ';
        }
        
        return $errors;
    }
}