<div class="page-header">
    <h2>Quản lý Độc giả</h2>
    <button class="btn btn-primary" onclick="memberApp.showCreateForm()">+ Thêm độc giả</button>
</div>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="Tìm kiếm theo mã, tên, email, số điện thoại...">
    <button onclick="memberApp.search()">Tìm kiếm</button>
    <button onclick="memberApp.clearSearch()">Xóa tìm kiếm</button>
</div>

<div id="formModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="memberApp.closeForm()">&times;</span>
        <h3 id="formTitle">Thêm độc giả mới</h3>
        
        <form id="memberForm">
            <input type="hidden" id="memberId" name="id">
            
            <div class="form-group">
                <label for="member_code">Mã độc giả <span class="required">*</span></label>
                <input type="text" id="member_code" name="member_code" required>
                <span class="error" id="error-member_code"></span>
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
                <label for="phone">Số điện thoại</label>
                <input type="text" id="phone" name="phone">
                <span class="error" id="error-phone"></span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Lưu</button>
                <button type="button" class="btn btn-secondary" onclick="memberApp.closeForm()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<div id="loading" class="loading">Đang xử lý...</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th width="50">STT</th>
                <th width="100">Mã độc giả</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th width="120">Số điện thoại</th>
                <th width="150">Thao tác</th>
            </tr>
        </thead>
        <tbody id="memberTableBody">
            <tr>
                <td colspan="6" class="text-center">Đang tải dữ liệu...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
const memberApp = {
    currentMode: 'create',
    
    loadList() {
        $.ajax({
            url: 'index.php?c=member&a=api&action=list',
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
    
    renderTable(members) {
        const tbody = $('#memberTableBody');
        
        if (members.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center">Chưa có dữ liệu</td></tr>');
            return;
        }
        
        let html = '';
        members.forEach((member, index) => {
            html += `
                <tr data-id="${member.id}">
                    <td>${index + 1}</td>
                    <td>${member.member_code}</td>
                    <td>${member.full_name}</td>
                    <td>${member.email}</td>
                    <td>${member.phone || ''}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="memberApp.edit(${member.id})">Sửa</button>
                        <button class="btn btn-sm btn-danger" onclick="memberApp.confirmDelete(${member.id})">Xóa</button>
                    </td>
                </tr>
            `;
        });
        
        tbody.html(html);
    },
    
    showCreateForm() {
        this.currentMode = 'create';
        $('#formTitle').text('Thêm độc giả mới');
        $('#memberForm')[0].reset();
        $('#memberId').val('');
        this.clearErrors();
        $('#formModal').fadeIn();
    },
    
    edit(id) {
        $.ajax({
            url: 'index.php?c=member&a=api&action=list',
            method: 'GET',
            dataType: 'json',
            success: (response) => {
                if (response.success) {
                    const member = response.data.find(m => m.id == id);
                    if (member) {
                        this.currentMode = 'update';
                        $('#formTitle').text('Cập nhật độc giả');
                        $('#memberId').val(member.id);
                        $('#member_code').val(member.member_code);
                        $('#full_name').val(member.full_name);
                        $('#email').val(member.email);
                        $('#phone').val(member.phone || '');
                        this.clearErrors();
                        $('#formModal').fadeIn();
                    }
                }
            }
        });
    },
    
    submitForm(e) {
        e.preventDefault();
        
        const formData = $('#memberForm').serialize();
        const action = this.currentMode === 'create' ? 'create' : 'update';
        
        $.ajax({
            url: `index.php?c=member&a=api&action=${action}`,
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
    
    confirmDelete(id) {
        if (confirm('Bạn có chắc chắn muốn xóa độc giả này?')) {
            this.delete(id);
        }
    },
    
    delete(id) {
        $.ajax({
            url: 'index.php?c=member&a=api&action=delete',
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
    
    search() {
        const keyword = $('#searchInput').val().trim();
        
        if (!keyword) {
            this.loadList();
            return;
        }
        
        $.ajax({
            url: `index.php?c=member&a=api&action=search&keyword=${encodeURIComponent(keyword)}`,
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
    
    clearSearch() {
        $('#searchInput').val('');
        this.loadList();
    },
    
    closeForm() {
        $('#formModal').fadeOut();
        $('#memberForm')[0].reset();
        this.clearErrors();
    },
    
    showErrors(errors) {
        this.clearErrors();
        for (let field in errors) {
            $(`#error-${field}`).text(errors[field]);
        }
    },
    
    clearErrors() {
        $('.error').text('');
    },
    
    showLoading() {
        $('#loading').show();
    },
    
    hideLoading() {
        $('#loading').hide();
    }
};

$(document).ready(function() {
    memberApp.loadList();
    
    $('#memberForm').on('submit', function(e) {
        memberApp.submitForm(e);
    });
    
    $('#searchInput').on('keypress', function(e) {
        if (e.which === 13) {
            memberApp.search();
        }
    });
});
</script>