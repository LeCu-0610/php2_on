<a href="?controller=home">Home</a> | <a href="?controller=category&action=index">Admin</a>
<br><br>

<h2>Danh sách sản phẩm</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Giá (VNĐ)</th>
        <th>Mô tả</th>
    </tr>
    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product['id'] ?></td>
            <td><?= $product['name'] ?></td>
            <td><?= number_format($product['price']) ?></td>
            <td><?= $product['description'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
