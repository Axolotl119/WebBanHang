<?php
// 1. Khởi tạo session
session_start();

// 2. Nạp các Model và Helper dùng chung (Rất quan trọng)
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/AccountModel.php'; // Nạp để login/register hoạt động
require_once 'app/helpers/SessionHelper.php'; // Nạp để header kiểm tra được trạng thái đăng nhập

// 3. Lấy và làm sạch URL
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// 4. Xác định Controller
// Ví dụ: localhost/webbanhang/product -> ProductController
$controllerName = isset($url[0]) && $url[0] != ''
    ? ucfirst($url[0]) . 'Controller'
    : 'DefaultController';

// 5. Xác định Action
// Ví dụ: localhost/webbanhang/product/add -> action là add
$action = isset($url[1]) && $url[1] != ''
    ? $url[1]
    : 'index';

// 6. Kiểm tra file Controller có tồn tại không
if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    die("Controller không tồn tại: app/controllers/$controllerName.php");
}

// 7. Nạp file Controller
require_once 'app/controllers/' . $controllerName . '.php';

// 8. Khởi tạo Object Controller
$controller = new $controllerName();

// 9. Kiểm tra hàm (Action) có tồn tại trong Controller không
if (!method_exists($controller, $action)) {
    die("Action không tồn tại: $action trong $controllerName");
}

// 10. Gọi Action và truyền các tham số còn lại (nếu có)
// Ví dụ: localhost/webbanhang/product/edit/5 -> truyền số 5 vào hàm edit
call_user_func_array([$controller, $action], array_slice($url, 2));