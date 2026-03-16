<?php

require_once('app/config/database.php');
require_once('app/models/ProductModel.php');

class DefaultController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        // Khởi tạo kết nối database
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Trang chủ của website
    public function index()
    {
        // Lấy danh sách sản phẩm để hiển thị ra trang chủ (nếu cần)
        $products = $this->productModel->getProducts();
        
        // Bạn có thể include trang list hoặc một trang home riêng
        // Nếu bạn đã có file home.php thì đổi tên ở đây
        include 'app/views/product/list.php';
    }
}