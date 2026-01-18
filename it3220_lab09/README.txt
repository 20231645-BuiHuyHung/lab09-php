# HỆ THỐNG QUẢN LÝ - IT3220 PHP LAB 09

## MÔ TẢ DỰ ÁN
Đây là project thực hành Lab 09 cho môn IT3220, bao gồm 2 module:
1. **Quản lý Sinh viên** (Students Management)
2. **Quản lý Thư viện** (Library Management - Books & Members)

## CÔNG NGHỆ SỬ DỤNG
- PHP 8.x với PDO
- MySQL/MariaDB
- jQuery 3.6.0
- Mô hình MVC
- Ajax không reload trang
- Prepared Statements (phòng SQL Injection)

## CẤU TRÚC THƯ MỤC

```
project/
├── app/
│   ├── config/
│   │   └── db.php                    # Cấu hình database
│   ├── core/
│   │   ├── Database.php              # PDO Connection (Singleton)
│   │   └── BaseController.php        # Controller cơ sở
│   ├── controllers/
│   │   ├── StudentController.php     # Controller Sinh viên
│   │   ├── BookController.php        # Controller Sách
│   │   └── MemberController.php      # Controller Độc giả
│   ├── models/
│   │   ├── StudentModel.php          # Model Sinh viên
│   │   ├── BookModel.php             # Model Sách
│   │   └── MemberModel.php           # Model Độc giả
│   └── views/
│       ├── layout.php                # Layout chung
│       ├── students/
│       │   └── index.php             # View Sinh viên
│       ├── books/
│       │   └── index.php             # View Sách
│       └── members/
│           └── index.php             # View Độc giả
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css             # CSS styling
│   │   └── js/
│   │       └── app.js                # JavaScript (nếu cần)
│   ├── index.php                     # Front Controller
│   └── test_db.php                   # Test kết nối DB
├── database/
│   └── it3220_php.sql                # SQL Scripts
└── README.txt                        # File này
```

## HƯỚNG DẪN CÀI ĐẶT

### Bước 1: Chuẩn bị môi trường
- Cài đặt XAMPP hoặc Laragon
- Đảm bảo Apache và MySQL đang chạy

### Bước 2: Import Database
1. Mở phpMyAdmin (http://localhost/phpmyadmin)
2. Import file `database/it3220_php.sql`
3. File SQL này sẽ tự động tạo:
   - Database: `it3220_php` (cho Students)
   - Database: `it3220_library` (cho Library)
   - Các bảng và dữ liệu mẫu

### Bước 3: Cấu hình Database
Mở file `app/config/db.php` và kiểm tra cấu hình:

```php
// Students Database
define('DB_STUDENT_HOST', 'localhost');
define('DB_STUDENT_NAME', 'it3220_php');
define('DB_STUDENT_USER', 'root');
define('DB_STUDENT_PASS', '');  // Thay password nếu cần

// Library Database  
define('DB_LIBRARY_HOST', 'localhost');
define('DB_LIBRARY_NAME', 'it3220_library');
define('DB_LIBRARY_USER', 'root');
define('DB_LIBRARY_PASS', '');  // Thay password nếu cần
```

### Bước 4: Copy project vào htdocs
- Copy toàn bộ thư mục project vào `C:\xampp\htdocs\` (hoặc `C:\laragon\www\`)
- Đổi tên thành `it3220_lab09`

### Bước 5: Chạy project

#### Test kết nối Database:
```
http://localhost/it3220_lab09/public/test_db.php
```

Kết quả mong đợi:
- ✓ Kết nối Student Database thành công
- ✓ Số lượng sinh viên: 7
- ✓ Kết nối Library Database thành công
- ✓ Số lượng sách: 5
- ✓ Số lượng độc giả: 5

#### Truy cập các module:

**1. Quản lý Sinh viên:**
```
http://localhost/it3220_lab09/public/index.php?c=student
```

**2. Quản lý Sách:**
```
http://localhost/it3220_lab09/public/index.php?c=book
```

**3. Quản lý Độc giả:**
```
http://localhost/it3220_lab09/public/index.php?c=member
```

## CHỨC NĂNG CHÍNH

### Module Sinh viên (Students)
✓ Danh sách sinh viên (Ajax load)
✓ Thêm sinh viên mới (Ajax - không reload)
✓ Sửa sinh viên (Ajax - không reload)
✓ Xóa sinh viên (Ajax - có confirm)
✓ Tìm kiếm theo mã/tên/email
✓ Validate: code, email bắt buộc và email đúng định dạng
✓ Kiểm tra trùng code/email

### Module Sách (Books)
✓ Danh sách sách (Ajax load)
✓ Thêm sách mới (Ajax)
✓ Sửa sách (Ajax)
✓ Xóa sách (Ajax)
✓ Tìm kiếm sách
✓ Validate: ISBN, title, author bắt buộc; quantity >= 0
✓ Kiểm tra trùng ISBN

### Module Độc giả (Members)
✓ Danh sách độc giả (Ajax load)
✓ Thêm độc giả mới (Ajax)
✓ Sửa độc giả (Ajax)
✓ Xóa độc giả (Ajax)
✓ Tìm kiếm độc giả
✓ Validate: member_code, email bắt buộc
✓ Kiểm tra trùng code/email

## ĐẶC ĐIỂM KỸ THUẬT

### 1. PDO với Prepared Statements
- Tất cả query đều dùng `prepare()` và `execute()`
- Không nối chuỗi SQL trực tiếp
- Phòng chống SQL Injection

### 2. Mô hình MVC
- **Model**: Xử lý database (StudentModel, BookModel, MemberModel)
- **View**: Hiển thị giao diện (index.php cho mỗi module)
- **Controller**: Điều phối logic (StudentController, BookController, MemberController)

### 3. Ajax Response Format
```json
{
  "success": true/false,
  "message": "Thông báo",
  "data": {...},      // Khi success
  "errors": {...}     // Khi validation fail
}
```

### 4. Error Handling
- Try-catch cho mọi thao tác database
- Validate server-side đầy đủ
- Hiển thị lỗi dưới từng field

## DEBUG

### Kiểm tra lỗi Ajax
1. Mở Chrome DevTools (F12)
2. Tab Network → XHR
3. Click vào request → Preview/Response

### Kiểm tra lỗi PHP
1. Xem file error log: `C:\xampp\apache\logs\error.log`
2. Hoặc bật display errors trong `index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## TESTING

### Test Cases bắt buộc:

#### Students:
1. ✓ Thêm sinh viên với đầy đủ thông tin
2. ✓ Thêm sinh viên thiếu code → Lỗi validation
3. ✓ Thêm sinh viên email sai format → Lỗi validation
4. ✓ Thêm sinh viên code trùng → Lỗi trùng
5. ✓ Sửa sinh viên → Cập nhật thành công
6. ✓ Xóa sinh viên → Confirm và xóa

#### Books:
1. ✓ Thêm sách với quantity = 5
2. ✓ Thêm sách với quantity âm → Lỗi validation
3. ✓ Thêm sách ISBN trùng → Lỗi trùng
4. ✓ Sửa/Xóa sách

#### Members:
1. ✓ Thêm độc giả đầy đủ
2. ✓ Email trùng → Lỗi
3. ✓ Tìm kiếm theo tên

## THANG ĐIỂM

### Phần 1: Students (5 điểm)
- Kết nối PDO: 1đ
- MVC đúng cấu trúc: 1đ
- CRUD với prepared statements: 1.5đ
- Ajax + JSON API: 1đ
- Điểm cộng (Search Ajax): +0.5đ

### Phần 2: Library (5 điểm)
- CSDL + PDO: 1đ
- Books CRUD Ajax: 2đ
- Members CRUD Ajax: 2đ
- Điểm cộng: +0.5đ

## LƯU Ý
- **KHÔNG** được viết SQL trực tiếp trong View
- **PHẢI** dùng prepared statements
- **PHẢI** validate server-side
- **KHÔNG** reload trang khi CRUD (trừ lần đầu load)

## MINH CHỨNG ẢNH

Cần chụp ít nhất 3 ảnh cho mỗi module:
1. Test DB thành công
2. Danh sách hiển thị đầy đủ
3. Thao tác Create/Update/Delete thành công (Network tab)

## LIÊN HỆ HỖ TRỢ

Nếu gặp lỗi, kiểm tra:
1. Apache và MySQL đã chạy chưa?
2. Database đã import đúng chưa?
3. Config db.php đúng username/password chưa?
4. File permissions OK chưa?

## BẢN QUYỀN
© 2024 IT3220 - Lab 09 Project
Phát triển cho mục đích học tập