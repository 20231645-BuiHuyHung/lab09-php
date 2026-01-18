<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Hệ thống quản lý' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>Hệ thống Quản lý IT3220</h1>
            <ul class="nav-links">
                <li><a href="index.php?c=student">Sinh viên</a></li>
                <li><a href="index.php?c=book">Sách</a></li>
                <li><a href="index.php?c=member">Độc giả</a></li>
                <li><a href="test_db.php">Test DB</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="container">
        <?php require_once __DIR__ . '/' . $viewPath . '.php'; ?>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 IT3220 - PHP MVC Ajax Project</p>
        </div>
    </footer>
    
    <script src="assets/js/app.js"></script>
</body>
</html>