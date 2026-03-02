<?php
class Database {
    private $host = "localhost";
    private $db_name = "my_store";  // Đảm bảo tên cơ sở dữ liệu là đúng
    private $username = "root";      // Tên người dùng của MySQL
    private $password = "";          // Mật khẩu (thường là rỗng cho root trên localhost)
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Kết nối tới cơ sở dữ liệu MySQL
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // Thiết lập chế độ lỗi của PDO là Exception để dễ dàng xử lý lỗi
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Đảm bảo mã hóa ký tự khi giao tiếp với cơ sở dữ liệu
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            // Xử lý lỗi kết nối và hiển thị thông báo lỗi
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
