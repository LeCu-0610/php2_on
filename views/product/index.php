<a href="?controller=home">Home</a> | <a href="?controller=category&action=index">Admin</a>
<br><br>
<a href="index.php?controller=category">Category</a> | 
<a href="index.php?controller=product">Product</a>

<h2>Danh sách sản phẩm</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Hình ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Mô tả</th>
        <th>Danh mục</th>
    </tr>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><img src="public/images/<?= $product['image'] ?>" width="80"></td>
            <td><?= $product['name'] ?></td>
            <td><?= number_format($product['price']) ?> VNĐ</td>
            <td><?= $product['description'] ?></td>
            <td><?= $product['category_name'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

