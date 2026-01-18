<?php
/**
 * Database Configuration
 * Cấu hình kết nối database cho cả Students và Library
 */

// Cấu hình cho Students Management
define('DB_STUDENT_HOST', 'localhost');
define('DB_STUDENT_NAME', 'it3220_php');
define('DB_STUDENT_USER', 'root');
define('DB_STUDENT_PASS', '');

// Cấu hình cho Library Management
define('DB_LIBRARY_HOST', 'localhost');
define('DB_LIBRARY_NAME', 'it3220_library');
define('DB_LIBRARY_USER', 'root');
define('DB_LIBRARY_PASS', '');

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// PDO Options
define('PDO_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
]);