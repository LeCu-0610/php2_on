<?php
require_once 'config.php';

class Product {

    // Lấy toàn bộ sản phẩm + tên danh mục
   

    // Tìm sản phẩm theo ID
    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("
            SELECT products.*, categories.name AS category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.id
            WHERE products.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm mới
    public static function create($name, $price, $description, $image, $category_id) {
        global $conn;
        $stmt = $conn->prepare("
            INSERT INTO products(name, price, description, image, category_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$name, $price, $description, $image, $category_id]);
    }

    // Cập nhật sản phẩm
    public static function update($id, $name, $price, $description, $image, $category_id) {
        global $conn;
        $stmt = $conn->prepare("
            UPDATE products
            SET name = ?, price = ?, description = ?, image = ?, category_id = ?
            WHERE id = ?
        ");
        return $stmt->execute([$name, $price, $description, $image, $category_id, $id]);
    }

    // Xóa sản phẩm
    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // 🔄 Lấy toàn bộ danh mục (dùng cho form)
    public static function getCategories() {
        global $conn;
        $stmt = $conn->query("SELECT * FROM categories");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔄 Lấy sản phẩm theo danh mục
    public static function getByCategory($category_id) {
        global $conn;
        $stmt = $conn->prepare("
            SELECT products.*, categories.name AS category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.id
            WHERE products.category_id = ?
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔄 Lấy URL hình ảnh an toàn
    public static function getImageUrl($filename) {
        return "public/images/" . htmlspecialchars($filename);
    }
}
