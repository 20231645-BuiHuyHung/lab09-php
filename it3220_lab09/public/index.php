<?php
/**
 * Front Controller
 * Xử lý routing theo mô hình c=controller&a=action
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load config và core
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/BaseController.php';

// Lấy controller và action từ query string
$controller = $_GET['c'] ?? 'student';
$action = $_GET['a'] ?? 'index';

// Mapping controller
$controllerMap = [
    'student' => 'StudentController',
    'book' => 'BookController',
    'member' => 'MemberController'
];

// Kiểm tra controller tồn tại
if (!isset($controllerMap[$controller])) {
    die('Controller not found');
}

$controllerClass = $controllerMap[$controller];
$controllerFile = __DIR__ . "/../app/controllers/{$controllerClass}.php";

// Load controller file
if (!file_exists($controllerFile)) {
    die("Controller file not found: {$controllerFile}");
}

require_once $controllerFile;

// Khởi tạo controller
$controllerInstance = new $controllerClass();

// Kiểm tra action tồn tại
if (!method_exists($controllerInstance, $action)) {
    die("Action '{$action}' not found in {$controllerClass}");
}

// Gọi action
$controllerInstance->$action();