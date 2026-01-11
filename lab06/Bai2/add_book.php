<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm sách</title>
</head>
<body>

<h2>Thêm sách vào kho thư viện</h2>

<form action="add_book_process.php" method="POST">

    Mã sách: <input type="text" name="id" required><br><br>

    Tên sách: <input type="text" name="title" required><br><br>

    Tác giả: <input type="text" name="author" required><br><br>

    Năm xuất bản: 
    <input type="number" name="year" min="1900" max="<?= date('Y') ?>" required><br><br>

    Thể loại:
    <select name="category" required>
        <option value="Giáo trình">Giáo trình</option>
        <option value="Kỹ năng">Kỹ năng</option>
        <option value="Văn học">Văn học</option>
        <option value="Khoa học">Khoa học</option>
        <option value="Khác">Khác</option>
    </select><br><br>

    Số lượng:
    <input type="number" name="quantity" min="0" required><br><br>

    <button type="submit">Thêm sách</button>

</form>

<br>
<a href="list_books.php">Xem danh sách sách</a>

</body>
</html>
