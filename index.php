<?php
// 1. Khởi tạo session
session_start();

// 2. Nạp các cấu hình và Model dùng chung
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/AccountModel.php';
require_once 'app/helpers/SessionHelper.php';

// Nạp thêm các Controller API (Theo ảnh 5.3)
require_once 'app/controllers/ProductApiController.php';
require_once 'app/controllers/CategoryApiController.php';

// 3. Lấy và xử lý URL
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// 4. Xác định Controller và Action mặc định
$controllerName = (isset($url[0]) && $url[0] != '') ? ucfirst($url[0]) . 'Controller' : 'DefaultController';
$action = (isset($url[1]) && $url[1] != '') ? $url[1] : 'index';

// ---------------------------------------------------------
// 5. XỬ LÝ ĐỊNH TUYẾN CHO API (Nội dung trang 93-94)
// ---------------------------------------------------------
if ($controllerName === 'ApiController' && isset($url[1])) {
    $apiControllerName = ucfirst($url[1]) . 'ApiController';
    
    if (file_exists('app/controllers/' . $apiControllerName . '.php')) {
        require_once 'app/controllers/' . $apiControllerName . '.php';
        $controller = new $apiControllerName();

        $method = $_SERVER['REQUEST_METHOD'];
        $id = $url[2] ?? null;

        // Tự động ánh xạ HTTP Method sang Action tương ứng
        switch ($method) {
            case 'GET':
                $action = $id ? 'show' : 'index';
                break;
            case 'POST':
                $action = 'store';
                break;
            case 'PUT':
                $action = $id ? 'update' : 'index'; // Thường update cần ID
                break;
            case 'DELETE':
                $action = $id ? 'destroy' : 'index';
                break;
            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method Not Allowed']);
                exit;
        }

        if (method_exists($controller, $action)) {
            if ($id) {
                call_user_func_array([$controller, $action], [$id]);
            } else {
                call_user_func_array([$controller, $action], []);
            }
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Action not found']);
        }
        exit; // Kết thúc sau khi xử lý API
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'Controller not found']);
        exit;
    }
}

// ---------------------------------------------------------
// 6. XỬ LÝ ĐỊNH TUYẾN CHO WEBSITE THÔNG THƯỜNG
// ---------------------------------------------------------
if (file_exists('app/controllers/' . $controllerName . '.php')) {
    require_once 'app/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();

    if (method_exists($controller, $action)) {
        // Truyền các tham số từ vị trí thứ 2 trở đi trong mảng $url
        call_user_func_array([$controller, $action], array_slice($url, 2));
    } else {
        die("Action không tồn tại: $action trong $controllerName");
    }
} else {
    die("Controller không tồn tại: app/controllers/$controllerName.php");
}