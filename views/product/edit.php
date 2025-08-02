<h2>Chỉnh sửa sản phẩm</h2>
<form method="post" action="index.php?controller=product&action=update">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    Tên sản phẩm: <input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>
    Giá: <input type="number" name="price" value="<?= $product['price'] ?>" required><br><br>
    Mô tả:<br>
    <textarea name="description" rows="4" cols="50"><?= $product['description'] ?></textarea><br><br>
    <button type="submit">Cập nhật</button>
</form>
