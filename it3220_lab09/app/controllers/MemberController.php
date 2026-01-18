<?php
/**
 * Member Controller
 */
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/MemberModel.php';

class MemberController extends BaseController {
    private $model;
    
    public function __construct() {
        $this->model = new MemberModel();
    }
    
    public function index() {
        $this->view('members/index', [
            'title' => 'Quản lý Độc giả'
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
            $members = $this->model->all();
            $this->json(['success' => true, 'data' => $members]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiCreate() {
        try {
            $data = [
                'member_code' => $this->getPost('member_code'),
                'full_name' => $this->getPost('full_name'),
                'email' => $this->getPost('email'),
                'phone' => $this->getPost('phone')
            ];
            
            $errors = $this->validateMember($data);
            if (!empty($errors)) {
                $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ', 'errors' => $errors], 422);
            }
            
            if ($this->model->isCodeExists($data['member_code'])) {
                $this->json(['success' => false, 'message' => 'Mã độc giả đã tồn tại', 'errors' => ['member_code' => 'Mã độc giả đã tồn tại']], 422);
            }
            
            if ($this->model->isEmailExists($data['email'])) {
                $this->json(['success' => false, 'message' => 'Email đã tồn tại', 'errors' => ['email' => 'Email đã tồn tại']], 422);
            }
            
            $id = $this->model->create($data);
            $member = $this->model->find($id);
            
            $this->json(['success' => true, 'message' => 'Thêm độc giả thành công', 'data' => $member]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiUpdate() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json(['success' => false, 'message' => 'Độc giả không tồn tại'], 404);
            }
            
            $data = [
                'member_code' => $this->getPost('member_code'),
                'full_name' => $this->getPost('full_name'),
                'email' => $this->getPost('email'),
                'phone' => $this->getPost('phone')
            ];
            
            $errors = $this->validateMember($data);
            if (!empty($errors)) {
                $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ', 'errors' => $errors], 422);
            }
            
            if ($this->model->isCodeExists($data['member_code'], $id)) {
                $this->json(['success' => false, 'message' => 'Mã độc giả đã tồn tại', 'errors' => ['member_code' => 'Mã độc giả đã tồn tại']], 422);
            }
            
            if ($this->model->isEmailExists($data['email'], $id)) {
                $this->json(['success' => false, 'message' => 'Email đã tồn tại', 'errors' => ['email' => 'Email đã tồn tại']], 422);
            }
            
            $this->model->update($id, $data);
            $member = $this->model->find($id);
            
            $this->json(['success' => true, 'message' => 'Cập nhật độc giả thành công', 'data' => $member]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiDelete() {
        try {
            $id = $this->getPost('id');
            
            if (!$id || !$this->model->find($id)) {
                $this->json(['success' => false, 'message' => 'Độc giả không tồn tại'], 404);
            }
            
            $this->model->delete($id);
            $this->json(['success' => true, 'message' => 'Xóa độc giả thành công']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function apiSearch() {
        try {
            $keyword = $this->getQuery('keyword', '');
            $members = $this->model->search($keyword);
            $this->json(['success' => true, 'data' => $members]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }
    
    private function validateMember($data) {
        $errors = [];
        
        if (empty($data['member_code'])) {
            $errors['member_code'] = 'Mã độc giả không được để trống';
        }
        
        if (empty($data['full_name'])) {
            $errors['full_name'] = 'Họ tên không được để trống';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email không được để trống';
        } else if (!$this->validateEmail($data['email'])) {
            $errors['email'] = 'Email không đúng định dạng';
        }
        
        return $errors;
    }
}