<?php
$booksFile   = __DIR__ . '/../data/books.json';
$membersFile = __DIR__ . '/../data/members.csv';
$borrowFile  = __DIR__ . '/../data/borrows.json';

$member_id = trim($_POST["member_id"]);
$book_id   = trim($_POST["book_id"]);
$borrow_date = $_POST["borrow_date"];
$days = intval($_POST["days"]);

// Load members.csv
$members = array_map('str_getcsv', file($membersFile));
$memberExists = false;

foreach ($members as $m) {
    if ($m[0] === $member_id) {
        $memberExists = true;
        break;
    }
}

if (!$memberExists) die("❌ Mã thành viên không tồn tại!");

// Load books.json
$books = json_decode(file_get_contents($booksFile), true);
$bookIndex = -1;

foreach ($books as $i => $b) {
    if ($b["id"] === $book_id) {
        $bookIndex = $i;
        break;
    }
}

if ($bookIndex == -1) die("❌ Mã sách không tồn tại!");
if ($books[$bookIndex]["quantity"] <= 0) die("❌ Sách đã hết!");

// Load borrows.json
$borrows = json_decode(file_get_contents($borrowFile), true);

// Tạo mã phiếu
$borrow_id = "PM" . time();

// Tính hạn trả
$due_date = date("Y-m-d", strtotime("$borrow_date + $days days"));

// Ghi phiếu
$borrows[] = [
    "borrow_id" => $borrow_id,
    "member_id" => $member_id,
    "book_id" => $book_id,
    "borrow_date" => $borrow_date,
    "due_date" => $due_date,
    "status" => "Đang mượn"
];

file_put_contents($borrowFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Giảm số lượng sách
$books[$bookIndex]["quantity"] -= 1;
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>✔️ Phiếu mượn tạo thành công!</h3>";
echo "<p>Mã phiếu: $borrow_id</p>";
echo "<a href='borrow_form.php'>Lập phiếu khác</a>";
?>
