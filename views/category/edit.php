<h2>Chỉnh sửa danh mục</h2>
<form method="post" action="index.php?controller=category&action=update">
    <input type="hidden" name="id" value="<?= $category['id'] ?>">
    Tên: <input type="text" name="name" value="<?= $category['name'] ?>"><br><br>
    Mô tả: <textarea name="description"><?= $category['description'] ?></textarea><br><br>
    <button type="submit">Cập nhật</button>
</form>
