<?php

require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Danh sách sản phẩm
    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    // Chi tiết sản phẩm
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        include 'app/views/product/show.php';
    }

    // Form thêm sản phẩm
    public function add()
    {
        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getCategories();

        include 'app/views/product/add.php';
    }

    // Lưu sản phẩm
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            $image = "";

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

                $target_dir = "uploads/";
                $image = $target_dir . basename($_FILES["image"]["name"]);

                move_uploaded_file($_FILES["image"]["tmp_name"], $image);
            }

            $result = $this->productModel->addProduct(
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            if (is_array($result)) {
                $errors = $result;
                include 'app/views/product/add.php';
            } else {
                header("Location: /webbanhang/Product");
            }
        }
    }

    // Form sửa
    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);

        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getCategories();

        include 'app/views/product/edit.php';
    }

    // Update sản phẩm
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            $image = $_POST['old_image'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

                $target_dir = "uploads/";
                $image = $target_dir . basename($_FILES["image"]["name"]);

                move_uploaded_file($_FILES["image"]["tmp_name"], $image);
            }

            $this->productModel->updateProduct(
                $id,
                $name,
                $description,
                $price,
                $category_id,
                $image
            );

            header("Location: /webbanhang/Product");
        }
    }

    public function increase($id)
    {
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['quantity']++;
        }

        header("Location: /webbanhang/Product/cart");
    }

    public function decrease($id)
    {
        if(isset($_SESSION['cart'][$id])){

            $_SESSION['cart'][$id]['quantity']--;

            if($_SESSION['cart'][$id]['quantity'] <= 0){
                unset($_SESSION['cart'][$id]);
            }
        }

        header("Location: /webbanhang/Product/cart");
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        $this->productModel->deleteProduct($id);
        header("Location: /webbanhang/Product");
    }

    // Thêm vào giỏ hàng
    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);

        if (!$product) {
            die("Product not found");
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id]['quantity']++;

        } else {

            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];
        }

        header("Location: /webbanhang/Product/cart");
    }

    // Hiển thị giỏ hàng
    public function cart()
    {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

        include 'app/views/product/Cart.php';
    }

    // Xóa sản phẩm khỏi giỏ
    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header("Location: /webbanhang/Product/cart");
    }

    // Thanh toán
    public function checkout()
    {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

        include 'app/views/product/Checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if(empty($name) || empty($phone) || empty($address)){
                echo "Vui lòng nhập đầy đủ thông tin!";
                return;
            }

            if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
                echo "Giỏ hàng trống!";
                return;
            }

            // Sau khi xử lý đơn hàng
            unset($_SESSION['cart']);

            include 'app/views/product/orderConfirmation.php';
        }
    }
}