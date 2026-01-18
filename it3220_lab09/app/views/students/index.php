<div class="page-header">
    <h2>Quản lý Sinh viên</h2>
    <button class="btn btn-primary" onclick="studentApp.showCreateForm()">+ Thêm sinh viên</button>
</div>

<!-- Search Box -->
<div class="search-box">
    <input type="text" id="searchInput" placeholder="Tìm kiếm theo mã, tên, email...">
    <button onclick="studentApp.search()">Tìm kiếm</button>
    <button onclick="studentApp.clearSearch()">Xóa tìm kiếm</button>
</div>

<!-- Form Modal -->
<div id="formModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="studentApp.closeForm()">&times;</span>
        <h3 id="formTitle">Thêm sinh viên mới</h3>
        
        <form id="studentForm">
            <input type="hidden" id="studentId" name="id">
            
            <div class="form-group">
                <label for="code">Mã sinh viên <span class="required">*</span></label>
                <input type="text" id="code" name="code" required>
                <span class="error" id="error-code"></span>
            </div>
            
            <div class="form-group">
                <label for="full_name">Họ và tên <span class="required">*</span></label>
                <input type="text" id="full_name" name="full_name" required>
                <span class="error" id="error-full_name"></span>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required>
                <span class="error" id="error-email"></span>
            </div>
            
            <div class="form-group">
                <label for="dob">Ngày sinh</label>
                <input type="date" id="dob" name="dob">
                <span class="error" id="error-dob"></span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">Lưu</button>
                <button type="button" class="btn btn-secondary" onclick="studentApp.closeForm()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<!-- Loading -->
<div id="loading" class="loading">Đang xử lý...</div>

<!-- Students Table -->
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th width="50">STT</th>
                <th width="100">Mã SV</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th width="120">Ngày sinh</th>
                <th width="150">Thao tác</th>
            </tr>
        </thead>
        <tbody id="studentTableBody">
            <tr>
                <td colspan="6" class="text-center">Đang tải dữ liệu...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
// Student App Object
const studentApp = {
    currentMode: 'create',
    
    // Load danh sách
    loadList() {
        $.ajax({
            url: 'index.php?c=student&a=api&action=list',
            method: 'GET',
            dataType: 'json',
            beforeSend: () => this.showLoading(),
            success: (response) => {
                this.hideLoading();
                if (response.success) {
                    this.renderTable(response.data);
                } else {
                    alert('Lỗi: ' + response.message);
                }
            },
            error: (xhr) => {
                this.hideLoading();
                alert('Lỗi kết nối: ' + xhr.statusText);
            }
        });
    },
    
    // Render bảng
    renderTable(students) {
        const tbody = $('#studentTableBody');
        
        if (students.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center">Chưa có dữ liệu</td></tr>');
            return;
        }
        
        let html = '';
        students.forEach((student, index) => {
            html += `
                <tr data-id="${student.id}">
                    <td>${index + 1}</td>
                    <td>${student.code}</td>
                    <td>${student.full_name}</td>
                    <td>${student.email}</td>
                    <td>${student.dob || ''}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="studentApp.edit(${student.id})">Sửa</button>
                        <button class="btn btn-sm btn-danger" onclick="studentApp.confirmDelete(${student.id})">Xóa</button>
                    </td>
                </tr>
            `;
        });
        
        tbody.html(html);
    },
    
    // Hiển thị form thêm
    showCreateForm() {
        this.currentMode = 'create';
        $('#formTitle').text('Thêm sinh viên mới');
        $('#studentForm')[0].reset();
        $('#studentId').val('');
        this.clearErrors();
        $('#formModal').fadeIn();
    },
    
    // Edit
    edit(id) {
        $.ajax({
            url: `index.php?c=student&a=api&action=list`,
            method: 'GET',
            dataType: 'json',
            success: (response) => {
                if (response.success) {
                    const student = response.data.find(s => s.id == id);
                    if (student) {
                        this.currentMode = 'update';
                        $('#formTitle').text('Cập nhật sinh viên');
                        $('#studentId').val(student.id);
                        $('#code').val(student.code);
                        $('#full_name').val(student.full_name);
                        $('#email').val(student.email);
                        $('#dob').val(student.dob || '');
                        this.clearErrors();
                        $('#formModal').fadeIn();
                    }
                }
            }
        });
    },
    
    // Submit form
    submitForm(e) {
        e.preventDefault();
        
        const formData = $('#studentForm').serialize();
        const action = this.currentMode === 'create' ? 'create' : 'update';
        
        $.ajax({
            url: `index.php?c=student&a=api&action=${action}`,
            method: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: () => this.showLoading(),
            success: (response) => {
                this.hideLoading();
                if (response.success) {
                    alert(response.message);
                    this.closeForm();
                    this.loadList();
                } else {
                    if (response.errors) {
                        this.showErrors(response.errors);
                    } else {
                        alert(response.message);
                    }
                }
            },
            error: (xhr) => {
                this.hideLoading();
                alert('Lỗi: ' + xhr.statusText);
            }
        });
    },
    
    // Confirm delete
    confirmDelete(id) {
        if (confirm('Bạn có chắc chắn muốn xóa sinh viên này?')) {
            this.delete(id);
        }
    },
    
    // Delete
    delete(id) {
        $.ajax({
            url: 'index.php?c=student&a=api&action=delete',
            method: 'POST',
            data: { id: id },
            dataType: 'json',
            beforeSend: () => this.showLoading(),
            success: (response) => {
                this.hideLoading();
                if (response.success) {
                    alert(response.message);
                    this.loadList();
                } else {
                    alert(response.message);
                }
            },
            error: (xhr) => {
                this.hideLoading();
                alert('Lỗi: ' + xhr.statusText);
            }
        });
    },
    
    // Search
    search() {
        const keyword = $('#searchInput').val().trim();
        
        if (!keyword) {
            this.loadList();
            return;
        }
        
        $.ajax({
            url: `index.php?c=student&a=api&action=search&keyword=${encodeURIComponent(keyword)}`,
            method: 'GET',
            dataType: 'json',
            beforeSend: () => this.showLoading(),
            success: (response) => {
                this.hideLoading();
                if (response.success) {
                    this.renderTable(response.data);
                }
            },
            error: (xhr) => {
                this.hideLoading();
                alert('Lỗi tìm kiếm: ' + xhr.statusText);
            }
        });
    },
    
    // Clear search
    clearSearch() {
        $('#searchInput').val('');
        this.loadList();
    },
    
    // Close form
    closeForm() {
        $('#formModal').fadeOut();
        $('#studentForm')[0].reset();
        this.clearErrors();
    },
    
    // Show errors
    showErrors(errors) {
        this.clearErrors();
        for (let field in errors) {
            $(`#error-${field}`).text(errors[field]);
        }
    },
    
    // Clear errors
    clearErrors() {
        $('.error').text('');
    },
    
    // Show loading
    showLoading() {
        $('#loading').show();
    },
    
    // Hide loading
    hideLoading() {
        $('#loading').hide();
    }
};

// Init
$(document).ready(function() {
    studentApp.loadList();
    
    $('#studentForm').on('submit', function(e) {
        studentApp.submitForm(e);
    });
    
    $('#searchInput').on('keypress', function(e) {
        if (e.which === 13) {
            studentApp.search();
        }
    });
});
</script>