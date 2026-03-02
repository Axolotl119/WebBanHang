<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";

    public function __construct($db)
    {
        // Khởi tạo kết nối cơ sở dữ liệu
        $this->conn = $db;
    }

    public function getCategories()
    {
        // Truy vấn lấy danh sách các danh mục
        $query = "SELECT id, name, description FROM " . $this->table_name;

        // Chuẩn bị và thực thi câu truy vấn
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        // Lấy kết quả dưới dạng đối tượng
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $result;
    }
}
?>
