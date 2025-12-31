<?php
// Input: name, class, email (GET)
// Output: Hiển thị thông tin cá nhân

$name  = $_GET['name']  ?? '';
$class = $_GET['class'] ?? '';
$email = $_GET['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin cá nhân</title>
</head>
<body>

<h2>Nhập thông tin cá nhân</h2>

<form method="get">
    Họ tên:
    <input type="text" name="name" required>
    <br><br>

    Lớp:
    <input type="text" name="class" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    <button type="submit">Gửi</button>
</form>

<?php if ($name): ?>
    <hr>
    <ul>
        <li>Họ tên: <?= $name ?></li>
        <li>Lớp: <?= $class ?></li>
        <li>Email: <?= $email ?></li>
    </ul>
<?php endif; ?>

</body>
</html>
