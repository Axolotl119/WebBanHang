<?php
class AccountModel
{
    private $conn;
    private $table_name = "account";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy thông tin tài khoản từ username
    public function getAccountByUsername($username)
    {
        $query = "SELECT * FROM account WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC); // Trả về mảng thay vì đối tượng
        return $result;
    }

    // Lưu tài khoản vào cơ sở dữ liệu
    public function save($username, $name, $password, $role = "user")
    {
        // Mã hóa mật khẩu trước khi lưu vào cơ sở dữ liệu
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO " . $this->table_name . "(username, password, role, name) 
                  VALUES (:username, :password, :role, :name)";
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu trước khi bind vào câu lệnh SQL
        $name = htmlspecialchars(strip_tags($name));
        $username = htmlspecialchars(strip_tags($username));

        // Gán giá trị vào câu lệnh
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword); // Lưu mật khẩu đã mã hóa
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':name', $name);

        // Thực thi câu lệnh SQL
        try {
            if ($stmt->execute()) {
                return true; // Thành công
            }
        } catch (Exception $e) {
            // Xử lý lỗi khi có sự cố xảy ra
            echo "Lỗi khi lưu tài khoản: " . $e->getMessage();
            return false;
        }
    }

    // Kiểm tra mật khẩu khi đăng nhập
    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }
}
?>
