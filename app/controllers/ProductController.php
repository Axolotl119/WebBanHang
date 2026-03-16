<?php

require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/SessionHelper.php';

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Kiểm tra quyền Admin
    private function isAdmin()
    {
        return SessionHelper::isAdmin();
    }

    // Hiển thị danh sách sản phẩm (Mở cho tất cả)
    public function index()
    {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }

    // Xem chi tiết sản phẩm (Mở cho tất cả)
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    // Form thêm sản phẩm (Chỉ Admin)
    public function add()
    {
        if (!$this->isAdmin()) {
            die("Bạn không có quyền truy cập chức năng này!");
        }
        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getCategories();
        include 'app/views/product/add.php';
    }

    // Lưu sản phẩm mới (Chỉ Admin)
    public function save()
    {
        if (!$this->isAdmin()) {
            die("Bạn không có quyền thực hiện hành động này!");
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;

            $image = "";
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/";
                $image = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $image);
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);

            if (is_array($result)) {
                $errors = $result;
                $categoryModel = new CategoryModel($this->db);
                $categories = $categoryModel->getCategories();
                include 'app/views/product/add.php';
            } else {
                header("Location: /webbanhang/Product");
            }
        }
    }

    // Form sửa sản phẩm (Chỉ Admin)
    public function edit($id)
    {
        if (!$this->isAdmin()) {
            die("Bạn không có quyền truy cập chức năng này!");
        }
        $product = $this->productModel->getProductById($id);
        $categoryModel = new CategoryModel($this->db);
        $categories = $categoryModel->getCategories();

        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không thấy sản phẩm.";
        }
    }

    // Cập nhật sản phẩm (Chỉ Admin)
    public function update()
    {
        if (!$this->isAdmin()) {
            die("Bạn không có quyền thực hiện hành động này!");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $image = $_POST['existing_image'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/";
                $image = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $image);
            }

            $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            header("Location: /webbanhang/Product");
        }
    }

    // Xóa sản phẩm (Chỉ Admin)
    public function delete($id)
    {
        if (!$this->isAdmin()) {
            die("Bạn không có quyền xóa sản phẩm!");
        }
        $this->productModel->deleteProduct($id);
        header("Location: /webbanhang/Product");
    }

    // --- Các hàm Giỏ hàng & Thanh toán (Cho tất cả User) ---

    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);
        if (!$product) die("Product not found");

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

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

    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/Cart.php';
    }

    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];
        include 'app/views/product/Checkout.php';
    }

    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            if (empty($name) || empty($phone) || empty($address)) die("Vui lòng nhập đầy đủ thông tin!");
            if (empty($_SESSION['cart'])) die("Giỏ hàng trống!");

            try {
                $sqlOrder = "INSERT INTO orders (name, phone, address) VALUES (:name, :phone, :address)";
                $stmtOrder = $this->db->prepare($sqlOrder);
                $stmtOrder->execute([':name' => $name, ':phone' => $phone, ':address' => $address]);
                $order_id = $this->db->lastInsertId();

                foreach ($_SESSION['cart'] as $product_id => $item) {
                    $sqlDetail = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                                  VALUES (:order_id, :product_id, :quantity, :price)";
                    $stmtDetail = $this->db->prepare($sqlDetail);
                    $stmtDetail->execute([
                        ':order_id' => $order_id,
                        ':product_id' => $product_id,
                        ':quantity' => $item['quantity'],
                        ':price' => $item['price']
                    ]);
                }
                unset($_SESSION['cart']);
                include 'app/views/product/orderConfirmation.php';
            } catch (PDOException $e) {
                die("Lỗi Database: " . $e->getMessage());
            }
        }
    }

    public function increase($id)
    {
        if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['quantity']++;
        header("Location: /webbanhang/Product/cart");
    }

    public function decrease($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']--;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) unset($_SESSION['cart'][$id]);
        }
        header("Location: /webbanhang/Product/cart");
    }

    public function removeFromCart($id)
    {
        unset($_SESSION['cart'][$id]);
        header("Location: /webbanhang/Product/cart");
    }
}