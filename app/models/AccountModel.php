<?php
class AccountModel {
    private $conn;
    private $table_name = "account";

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. Lấy thông tin tài khoản bằng username (Giống sách trang 70)
    public function getAccountByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        // Trả về Object để dùng $user->username thay vì $user['username'] (đúng chuẩn sách)
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 2. Lưu tài khoản mới (Đăng ký)
    public function save($username, $password, $role = 'user') {
        // Kiểm tra xem username đã tồn tại chưa
        if ($this->getAccountByUsername($username)) {
            return false; 
        }

        $query = "INSERT INTO " . $this->table_name . " SET username=:username, password=:password, role=:role";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu (Security)
        $username = htmlspecialchars(strip_tags($username));
        $role = htmlspecialchars(strip_tags($role));
        
        // Mã hóa mật khẩu theo cơ chế BCRYPT (Giống sách trang 70)
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Gán dữ liệu vào câu lệnh
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":role", $role);

        return $stmt->execute();
    }
}