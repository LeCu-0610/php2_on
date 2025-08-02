<?php
require_once 'models/Category.php';

class CategoryController {
    public function index() {
        $categories = Category::all();
        include 'views/category/index.php';
    }

    public function create() {
        include 'views/category/create.php';
    }

    public function store() {
        Category::create($_POST['name'], $_POST['description']);
        header('Location: index.php?controller=category&action=index');
    }

    public function edit() {
        $category = Category::find($_GET['id']);
        include 'views/category/edit.php';
    }

    public function update() {
        Category::update($_POST['id'], $_POST['name'], $_POST['description']);
        header('Location: index.php?controller=category&action=index');
    }

    public function delete() {
        Category::delete($_GET['id']);
        header('Location: index.php?controller=category&action=index');
    }
}
