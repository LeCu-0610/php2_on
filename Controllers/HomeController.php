<?php
require_once 'models/Product.php'; 

class HomeController {
    public function index() {
        $products = Product::get(); 
        include 'views/home.php';
    }
}