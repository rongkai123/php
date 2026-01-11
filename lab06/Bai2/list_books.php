<?php
$booksFile = __DIR__ . '/../data/books.json';
$books = json_decode(file_get_contents($booksFile), true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
</head>
<body>

<h2>Danh sách sách trong thư viện</h2>

<a href="add_book.php">Thêm sách</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Mã sách</th>
        <th>Tên sách</th>
        <th>Tác giả</th>
        <th>Năm XB</th>
        <th>Thể loại</th>
        <th>Số lượng</th>
    </tr>

<?php foreach ($books as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b["id"]) ?></td>
        <td><?= htmlspecialchars($b["title"]) ?></td>
        <td><?= htmlspecialchars($b["author"]) ?></td>
        <td><?= htmlspecialchars($b["year"]) ?></td>
        <td><?= htmlspecialchars($b["category"]) ?></td>
        <td><?= htmlspecialchars($b["quantity"]) ?></td>
    </tr>
<?php endforeach; ?>

</table>

</body>
</html>
