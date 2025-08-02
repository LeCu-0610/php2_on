<a href="?controller=home">Home</a> | <a href="?controller=category&action=index">Admin</a>
<br><br>
<a href="index.php?controller=category">Category</a> | 
<a href="index.php?controller=product">Product</a>

<h2>Danh mục sản phẩm</h2>

<a href="index.php?controller=category&action=create">
    <button>+ Thêm danh mục</button>
</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Tên</th><th>Hành động</th>
    </tr>
    <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= $cat['id'] ?></td>
            <td><?= $cat['name'] ?></td>
            <td>
                <a href="index.php?controller=category&action=edit&id=<?= $cat['id'] ?>">Sửa</a> | 
                <a href="index.php?controller=category&action=delete&id=<?= $cat['id'] ?>" onclick="return confirm('Bạn có chắc chắn xóa không?')">Xóa</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
