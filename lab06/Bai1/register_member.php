<?php
// Lấy dữ liệu cũ nếu quay lại từ member_result.php
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$birthday = $_POST['birthday'] ?? '';
$gender = $_POST['gender'] ?? '';
$address = $_POST['address'] ?? '';
$errors = $errors ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thẻ thư viện</title>
</head>
<body>

<h2>Đăng ký thẻ thư viện</h2>

<!-- Hiển thị lỗi -->
<?php if (!empty($errors)): ?>
    <div style="color:red;">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="member_result.php">

    Họ tên: <br>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required><br><br>

    Email: <br>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br><br>

    Số điện thoại: <br>
    <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required><br><br>

    Ngày sinh: <br>
    <input type="date" name="birthday" value="<?= htmlspecialchars($birthday) ?>" required><br><br>

    Giới tính: <br>
    <input type="radio" name="gender" value="Nam" <?= ($gender=="Nam")?"checked":""; ?>> Nam
    <input type="radio" name="gender" value="Nữ" <?= ($gender=="Nữ")?"checked":""; ?>> Nữ
    <input type="radio" name="gender" value="Khác" <?= ($gender=="Khác")?"checked":""; ?>> Khác
    <br><br>

    Địa chỉ: <br>
    <textarea name="address"><?= htmlspecialchars($address) ?></textarea><br><br>

    <button type="submit">Đăng ký</button>
    <button type="reset">Làm lại</button>

</form>

</body>
</html>
