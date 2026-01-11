<?php
$booksFile = __DIR__ . '/../data/books.json';

$id       = trim($_POST['id']);
$title    = trim($_POST['title']);
$author   = trim($_POST['author']);
$year     = intval($_POST['year']);
$category = $_POST['category'];
$quantity = intval($_POST['quantity']);

$errors = [];

// Validate
if ($year < 1900 || $year > date("Y")) {
    $errors[] = "Năm xuất bản không hợp lệ!";
}

if ($quantity < 0) {
    $errors[] = "Số lượng phải >= 0!";
}

if (!empty($errors)) {
    foreach ($errors as $e) echo "<p style='color:red;'>$e</p>";
    echo "<a href='add_book.php'>Quay lại</a>";
    exit;
}

// Đọc file JSON
$books = json_decode(file_get_contents($booksFile), true);

// Kiểm tra trùng mã
foreach ($books as $b) {
    if ($b["id"] === $id) {
        die("❌ Mã sách đã tồn tại! <a href='add_book.php'>Nhập lại</a>");
    }
}

// Thêm sách mới
$books[] = [
    "id"       => $id,
    "title"    => $title,
    "author"   => $author,
    "year"     => $year,
    "category" => $category,
    "quantity" => $quantity
];

// Lưu lại
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>✔️ Thêm sách thành công!</h3>";
echo "<a href='add_book.php'>Thêm sách khác</a> | <a href='list_books.php'>Xem danh sách</a>";
?>
