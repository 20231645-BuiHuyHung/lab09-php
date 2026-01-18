<?php
/**
 * Database Class
 * Singleton pattern để quản lý kết nối PDO
 */
class Database {
    private static $instances = [];
    
    /**
     * Lấy kết nối PDO theo database name
     * @param string $dbType 'student' hoặc 'library'
     * @return PDO
     */
    public static function getConnection($dbType = 'student') {
        if (!isset(self::$instances[$dbType])) {
            try {
                if ($dbType === 'student') {
                    $dsn = "mysql:host=" . DB_STUDENT_HOST . ";dbname=" . DB_STUDENT_NAME . ";charset=utf8mb4";
                    $username = DB_STUDENT_USER;
                    $password = DB_STUDENT_PASS;
                } else if ($dbType === 'library') {
                    $dsn = "mysql:host=" . DB_LIBRARY_HOST . ";dbname=" . DB_LIBRARY_NAME . ";charset=utf8mb4";
                    $username = DB_LIBRARY_USER;
                    $password = DB_LIBRARY_PASS;
                } else {
                    throw new Exception("Invalid database type: {$dbType}");
                }
                
                self::$instances[$dbType] = new PDO($dsn, $username, $password, PDO_OPTIONS);
            } catch (PDOException $e) {
                die("Database Connection Error ({$dbType}): " . $e->getMessage());
            }
        }
        
        return self::$instances[$dbType];
    }
    
    /**
     * Ngăn clone instance
     */
    private function __clone() {}
    
    /**
     * Ngăn unserialize
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}