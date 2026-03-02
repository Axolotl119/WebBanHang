<?php
session_start();

// Load necessary models and helpers
require_once 'app/models/ProductModel.php';
require_once 'app/helpers/SessionHelper.php';
require_once 'app/controllers/ProductApiController.php';
require_once 'app/controllers/CategoryApiController.php';

// Process URL
$url = isset($_GET['url']) ? filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL) : '';
$urlParts = explode('/', $url);

// Determine the controller
$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'ProductController';
$action = !empty($urlParts[1]) ? $urlParts[1] : 'index';

// API Routing
if ($controllerName === 'ApiController' && isset($urlParts[1])) {
    $apiControllerName = ucfirst($urlParts[1]) . 'ApiController';
    $controllerFile = "app/controllers/$apiControllerName.php";

    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $apiControllerName();
        
        // Determine HTTP method and action
        $method = $_SERVER['REQUEST_METHOD'];
        $id = $urlParts[2] ?? null;
        
        switch ($method) {
            case 'GET':
                $action = $id ? 'show' : 'index';
                break;
            case 'POST':
                $action = 'store';
                break;
            case 'PUT':
                $action = $id ? 'update' : '';
                break;
            case 'DELETE':
                $action = $id ? 'destroy' : '';
                break;
            default:
                http_response_code(405);
                echo json_encode(['message' => 'Method Not Allowed']);
                exit;
        }
        
        // Execute the action if exists
        if (method_exists($controller, $action)) {
            call_user_func_array([$controller, $action], $id ? [$id] : []);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Action not found']);
        }
        exit;
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'Controller not found']);
        exit;
    }
}

// Non-API Controller Routing
$controllerFile = "app/controllers/$controllerName.php";
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
} else {
    die('Controller not found');
}

// Check if the action exists in the controller
if (method_exists($controller, $action)) {
    call_user_func_array([$controller, $action], array_slice($urlParts, 2));
} else {
    die('Action not found');
}
