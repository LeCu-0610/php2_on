<?php
    $controller = $_GET['controller'] ?? 'home';  
    $action = $_GET['action'] ?? 'index';

switch ($controller) {  
    case 'category':
        require_once 'controllers/CategoryController.php';
        $ctrl = new CategoryController();
        break;

    case 'product':
        require_once 'controllers/ProductController.php';
        $ctrl = new ProductController();
        break;

    case 'home':
        require_once 'controllers/HomeController.php';
        $ctrl = new HomeController();
        break;

    default:
        echo "<h1>404 - Controller '$controller' Not Found</h1>";
        exit;
}

// Gọi action nếu tồn tại
if (method_exists($ctrl, $action)) {
    $ctrl->$action();
} else {
    echo "<h1>404 - Action '$action' Not Found in Controller '$controller'</h1>";
}