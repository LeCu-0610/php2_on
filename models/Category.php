<?php
require_once 'config.php';

class Category {
    public static function all() {
        global $conn;
        $stmt = $conn->query("SELECT * FROM categories");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($name) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO categories(name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public static function update($id, $name) {
        global $conn;
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        return $stmt->execute([$name, $id]);
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
