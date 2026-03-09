<?php

// Khởi tạo session
session_start();

// Load model cần thiết
require_once 'app/models/ProductModel.php';

// Lấy URL
$url = isset($_GET['url']) ? $_GET['url'] : "";

// Xóa dấu "/" cuối
$url = rtrim($url, '/');

// Lọc URL
$url = filter_var($url, FILTER_SANITIZE_URL);

// Tách URL
$url = explode('/', $url);


// Xác định controller
$controllerName = isset($url[0]) && $url[0] != ''
    ? ucfirst($url[0]) . 'Controller'
    : 'DefaultController';


// Xác định action
$action = isset($url[1]) && $url[1] != ''
    ? $url[1]
    : 'index';


// Kiểm tra controller tồn tại
if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    die('Controller not found');
}


// Load controller
require_once 'app/controllers/' . $controllerName . '.php';


// Tạo object controller
$controller = new $controllerName();


// Kiểm tra action tồn tại
if (!method_exists($controller, $action)) {
    die('Action not found');
}


// Gọi action và truyền tham số
call_user_func_array([$controller, $action], array_slice($url, 2));