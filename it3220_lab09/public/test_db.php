<?php
/**
 * Test Database Connection
 * Kiểm tra kết nối PDO và đếm số bản ghi
 */

require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/core/Database.php';

echo "<h2>Test Database Connection</h2>";

// Test Student Database
echo "<h3>1. Student Database (it3220_php)</h3>";
try {
    $db = Database::getConnection('student');
    echo "✓ Kết nối thành công!<br>";
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM students");
    $result = $stmt->fetch();
    echo "✓ Số lượng sinh viên: <strong>{$result['total']}</strong><br>";
    
    // Lấy 3 bản ghi đầu
    $stmt = $db->query("SELECT * FROM students LIMIT 3");
    $students = $stmt->fetchAll();
    
    echo "<br><strong>Dữ liệu mẫu:</strong><br>";
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse'>";
    echo "<tr><th>ID</th><th>Code</th><th>Full Name</th><th>Email</th><th>DOB</th></tr>";
    foreach ($students as $s) {
        echo "<tr>";
        echo "<td>{$s['id']}</td>";
        echo "<td>{$s['code']}</td>";
        echo "<td>{$s['full_name']}</td>";
        echo "<td>{$s['email']}</td>";
        echo "<td>{$s['dob']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "✗ Lỗi kết nối: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test Library Database
echo "<h3>2. Library Database (it3220_library)</h3>";
try {
    $db = Database::getConnection('library');
    echo "✓ Kết nối thành công!<br>";
    
    // Books
    $stmt = $db->query("SELECT COUNT(*) as total FROM books");
    $result = $stmt->fetch();
    echo "✓ Số lượng sách: <strong>{$result['total']}</strong><br>";
    
    // Members
    $stmt = $db->query("SELECT COUNT(*) as total FROM members");
    $result = $stmt->fetch();
    echo "✓ Số lượng độc giả: <strong>{$result['total']}</strong><br>";
    
    // Lấy 3 sách đầu
    $stmt = $db->query("SELECT * FROM books LIMIT 3");
    $books = $stmt->fetchAll();
    
    echo "<br><strong>Dữ liệu sách mẫu:</strong><br>";
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse'>";
    echo "<tr><th>ID</th><th>ISBN</th><th>Title</th><th>Author</th><th>Quantity</th></tr>";
    foreach ($books as $b) {
        echo "<tr>";
        echo "<td>{$b['id']}</td>";
        echo "<td>{$b['isbn']}</td>";
        echo "<td>{$b['title']}</td>";
        echo "<td>{$b['author']}</td>";
        echo "<td>{$b['quantity']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "✗ Lỗi kết nối: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p><strong>✓ Test hoàn tất!</strong></p>";
echo "<p><a href='index.php?c=student'>→ Đến trang Quản lý Sinh viên</a></p>";
echo "<p><a href='index.php?c=book'>→ Đến trang Quản lý Sách</a></p>";
echo "<p><a href='index.php?c=member'>→ Đến trang Quản lý Độc giả</a></p>";