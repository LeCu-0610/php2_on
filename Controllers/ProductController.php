<?php
require_once 'models/Product.php';

class ProductController {
    public function index() {
        $products = Product::all();
        include 'views/product/index.php';
    }

    public function create() {
        include 'views/product/create.php';
    }

    public function store() {
        Product::create($_POST['name'], $_POST['price'], $_POST['description']);
        header('Location: index.php?controller=product');
    }

    public function edit() {
        $product = Product::find($_GET['id']);
        include 'views/product/edit.php';
    }

    public function update() {
        Product::update($_POST['id'], $_POST['name'], $_POST['price'], $_POST['description']);
        header('Location: index.php?controller=product');
    }

    public function delete() {
        Product::delete($_GET['id']);
        header('Location: index.php?controller=product');
    }
}
