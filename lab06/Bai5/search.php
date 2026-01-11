<?php
$booksFile = __DIR__ . '/../data/books.json';

// Đọc file JSON
$books = [];
if (file_exists($booksFile)) {
    $books = json_decode(file_get_contents($booksFile), true);
}

// Lấy dữ liệu GET
$kw = trim($_GET['kw'] ?? '');
$category = $_GET['category'] ?? 'all';
$year_from = intval($_GET['year_from'] ?? 0);
$year_to = intval($_GET['year_to'] ?? 0);

// Biến kết quả
$results = [];

// Chỉ lọc khi người dùng bấm Search (tức là có ít nhất 1 tham số GET)
if (!empty($_GET)) {

    foreach ($books as $b) {

        // Lọc từ khóa theo title hoặc author
        if ($kw !== '' && stripos($b['title'], $kw) === false && stripos($b['author'], $kw) === false) {
            continue;
        }

        // Lọc thể loại
        if ($category !== 'all' && $b['category'] !== $category) {
            continue;
        }

        // Lọc theo năm xuất bản từ–đến
        if ($year_from > 0 && $b['year'] < $year_from) {
            continue;
        }
        if ($year_to > 0 && $b['year'] > $year_to) {
            continue;
        }

        $results[] = $b;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sách</title>
</head>
<body>

<h2>Tìm kiếm sách trong kho</h2>

<form method="GET">
    Từ khóa (tên hoặc tác giả):<br>
    <input type="text" name="kw" value="<?= htmlspecialchars($kw) ?>"><br><br>

    Thể loại:<br>
    <select name="category">
        <option value="all">-- Tất cả --</option>
        <option value="Giáo trình" <?= $category == "Giáo trình" ? "selected" : "" ?>>Giáo trình</option>
        <option value="Kỹ năng" <?= $category == "Kỹ năng" ? "selected" : "" ?>>Kỹ năng</option>
        <option value="Văn học" <?= $category == "Văn học" ? "selected" : "" ?>>Văn học</option>
        <option value="Khoa học" <?= $category == "Khoa học" ? "selected" : "" ?>>Khoa học</option>
        <option value="Khác" <?= $category == "Khác" ? "selected" : "" ?>>Khác</option>
    </select><br><br>

    Năm xuất bản từ: <input type="number" name="year_from" value="<?= htmlspecialchars($year_from) ?>" min="0">
    đến: <input type="number" name="year_to" value="<?= htmlspecialchars($year_to) ?>" min="0"><br><br>

    <button type="submit">Search</button>
</form>

<hr>

<?php if (!empty($_GET)): ?>

    <?php if (empty($results)): ?>
        <p style="color:red;">Không tìm thấy sách nào phù hợp!</p>
    <?php else: ?>
        <h3>Kết quả tìm kiếm</h3>

        <table border="1" cellspacing="0" cellpadding="8">
            <tr>
                <th>Mã sách</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Năm XB</th>
                <th>Thể loại</th>
                <th>Số lượng</th>
            </tr>

            <?php foreach ($results as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['id']) ?></td>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= htmlspecialchars($r['author']) ?></td>
                    <td><?= htmlspecialchars($r['year']) ?></td>
                    <td><?= htmlspecialchars($r['category']) ?></td>
                    <td><?= htmlspecialchars($r['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
