<?php
$booksFile  = __DIR__ . '/../data/books.json';
$borrowFile = __DIR__ . '/../data/borrows.json';

$borrow_id = trim($_POST["borrow_id"]);
$return_date = $_POST["return_date"];

// Load borrows.json
$borrows = json_decode(file_get_contents($borrowFile), true);

$found = false;
foreach ($borrows as &$b) {
    if ($b["borrow_id"] === $borrow_id && $b["status"] === "Đang mượn") {
        $found = true;
        $b["status"] = "Đã trả";
        $b["return_date"] = $return_date;

        // Tăng lại số lượng sách
        $books = json_decode(file_get_contents($booksFile), true);
        foreach ($books as &$book) {
            if ($book["id"] === $b["book_id"]) {
                $book["quantity"] += 1;
                break;
            }
        }

        file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        break;
    }
}

if (!$found) die("❌ Phiếu không hợp lệ hoặc đã trả!");

file_put_contents($borrowFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "<h3>✔️ Trả sách thành công!</h3>";
echo "<a href='return_form.php'>Trả phiếu khác</a>";
?>
