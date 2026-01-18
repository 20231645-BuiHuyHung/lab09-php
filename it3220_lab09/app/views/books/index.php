<div class="page-header">
    <h2>Quản lý Sách</h2>
    <button class="btn btn-primary" onclick="bookApp.showCreateForm()">+ Thêm sách</button>
</div>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="Tìm kiếm theo ISBN, tên sách, tác giả...">
    <button onclick="bookApp.search()">Tìm kiếm</button>
    <button onclick="bookApp.clearSearch()">Xóa tìm kiếm</button>
</div>

<div id="formModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="bookApp.closeForm()">&times;</span>
        <h3 id="formTitle">Thêm sách mới</h3>
        
        <form id="bookForm">
            <input type="hidden" id="bookId" name="id">
            
            <div class="form-group">
                <label for="isbn">ISBN <span class="required">*</span></label>
                <input type="text" id="isbn" name="isbn" required>
                <span class="error" id="error-isbn"></span>
            </div>
            
            <div class="form-group">
                <label for="title">Tên sách <span class="required">*</span></label>
                <input type="text" id="title" name="title" required>
                <span class="error" id="error-title"></span>
            </div>
            
            <div class="form-group">
                <label for="author">Tác giả <span class="required">*</span></label>
                <input type="text" id="author" name="author" required>
                <span class="error" id="error-author"></span>
            </div>
            
            <div class="form-group">
                <label for="category">Thể loại</label>
                <input type="text" id="category" name="category">
                <span class="error" id="error-category"></span>
            </div>
            
            <div class="form-group">
                <label for="quantity">Số lượng <span class="required">*</span></label>
                <input type="number" id="quantity" name="quantity" min="0" value="1" required>
                <span class="error" id="error-quantity"></span>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Lưu</button>
                <button type="button" class="btn btn-secondary" onclick="bookApp.closeForm()">Hủy</button>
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
                <th width="120">ISBN</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th width="120">Thể loại</th>
                <th width="80">SL</th>
                <th width="150">Thao tác</th>
            </tr>
        </thead>
        <tbody id="bookTableBody">
            <tr>
                <td colspan="7" class="text-center">Đang tải dữ liệu...</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
const bookApp = {
    currentMode: 'create',
    
    loadList() {
        $.ajax({
            url: 'index.php?c=book&a=api&action=list',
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
                alert('Lỗi kết nối: ' + xhr.statusText);
            }
        });
    },
    
    renderTable(books) {
        const tbody = $('#bookTableBody');
        
        if (books.length === 0) {
            tbody.html('<tr><td colspan="7" class="text-center">Chưa có dữ liệu</td></tr>');
            return;
        }
        
        let html = '';
        books.forEach((book, index) => {
            html += `
                <tr data-id="${book.id}">
                    <td>${index + 1}</td>
                    <td>${book.isbn}</td>
                    <td>${book.title}</td>
                    <td>${book.author}</td>
                    <td>${book.category || ''}</td>
                    <td>${book.quantity}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="bookApp.edit(${book.id})">Sửa</button>
                        <button class="btn btn-sm btn-danger" onclick="bookApp.confirmDelete(${book.id})">Xóa</button>
                    </td>
                </tr>
            `;
        });
        
        tbody.html(html);
    },
    
    showCreateForm() {
        this.currentMode = 'create';
        $('#formTitle').text('Thêm sách mới');
        $('#bookForm')[0].reset();
        $('#bookId').val('');
        $('#quantity').val(1);
        this.clearErrors();
        $('#formModal').fadeIn();
    },
    
    edit(id) {
        $.ajax({
            url: 'index.php?c=book&a=api&action=list',
            method: 'GET',
            dataType: 'json',
            success: (response) => {
                if (response.success) {
                    const book = response.data.find(b => b.id == id);
                    if (book) {
                        this.currentMode = 'update';
                        $('#formTitle').text('Cập nhật sách');
                        $('#bookId').val(book.id);
                        $('#isbn').val(book.isbn);
                        $('#title').val(book.title);
                        $('#author').val(book.author);
                        $('#category').val(book.category || '');
                        $('#quantity').val(book.quantity);
                        this.clearErrors();
                        $('#formModal').fadeIn();
                    }
                }
            }
        });
    },
    
    submitForm(e) {
        e.preventDefault();
        
        const formData = $('#bookForm').serialize();
        const action = this.currentMode === 'create' ? 'create' : 'update';
        
        $.ajax({
            url: `index.php?c=book&a=api&action=${action}`,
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
        if (confirm('Bạn có chắc chắn muốn xóa sách này?')) {
            this.delete(id);
        }
    },
    
    delete(id) {
        $.ajax({
            url: 'index.php?c=book&a=api&action=delete',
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
            url: `index.php?c=book&a=api&action=search&keyword=${encodeURIComponent(keyword)}`,
            method: 'GET',
            dataType: 'json',
            beforeSend: () => this.showLoading(),
            success: (response) => {
                this.hideLoading();
                if (response.success) {
                    this.renderTable(response.data);
                }
            }
        });
    },
    
    clearSearch() {
        $('#searchInput').val('');
        this.loadList();
    },
    
    closeForm() {
        $('#formModal').fadeOut();
        $('#bookForm')[0].reset();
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
    bookApp.loadList();
    $('#bookForm').on('submit', (e) => bookApp.submitForm(e));
    $('#searchInput').on('keypress', (e) => {
        if (e.which === 13) bookApp.search();
    });
});
</script>   