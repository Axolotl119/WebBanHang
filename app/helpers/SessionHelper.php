<?php
class SessionHelper {

    // Khởi động session nếu chưa bắt đầu (Đúng theo sách trang 77)
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Kiểm tra người dùng đã đăng nhập chưa
    public static function isLoggedIn() {
        self::start(); // Tự động gọi start để đảm bảo session sẵn sàng
        return isset($_SESSION['username']);
    }

    // Kiểm tra người dùng có phải admin không
    public static function isAdmin() {
        self::start();
        // Sử dụng 'role' cho khớp với AccountController của bạn
        return isset($_SESSION['username']) && 
               isset($_SESSION['role']) && 
               $_SESSION['role'] === 'admin';
    }

    // Lấy vai trò của người dùng, mặc định là 'guest'
    public static function getRole() {
        self::start();
        return $_SESSION['role'] ?? 'guest';
    }

    // Thêm phương thức kiểm tra role cụ thể
    public static function hasRole($role) {
        self::start();
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
}
?>