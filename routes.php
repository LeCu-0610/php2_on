<?php

require_once 'controllers/HomeController.php';

$uri = trim($_SERVER['REQUEST_URI'], '/');

// Chỉ lấy phần cuối cùng sau dấu "/"
$route = basename($uri);

// DEBUG xem kết quả
// echo "<pre>ROUTE: $route</pre>";

switch ($route) {
    case '':
    case 'index.php':
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    default:
        echo "<h1>404 - Không tìm thấy trang.</h1>";
        break;
}

// 'user/:id' => [
    //     'controller' => 'UserController',
    //     'method' => 'show'
    // ],
    // 'post/:id/edit' => [
    //     'controller' => 'PostController',
    //     'method' => 'edit'
    // ],