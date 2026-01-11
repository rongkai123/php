<?php

// Lấy dữ liệu POST
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$birthday = trim($_POST['birthday'] ?? '');
$gender   = trim($_POST['gender'] ?? '');
$address  = trim($_POST['address'] ?? '');

$errors = [];

// Validate dữ liệu
if ($name === '') $errors[] = "Họ tên không được để trống";
if ($email === '') $errors[] = "Email không được để trống";
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không đúng định dạng";

if ($phone === '') $errors[] = "Số điện thoại không được để trống";
elseif (!preg_match('/^[0-9]{9,11}$/', $phone)) $errors[] = "Số điện thoại phải gồm 9-11 chữ số";

if ($birthday === '') $errors[] = "Ngày sinh không được để trống";

// Nếu lỗi → quay lại form
if (!empty($errors)) {
    include 'register_member.php';
    exit;
}

// Tạo thư mục data nếu chưa có
if (!file_exists("../data")) {
    mkdir("../data", 0777, true);
}

// Tạo mã thành viên tự động
$filepath = "../data/members.csv";

if (!file_exists($filepath)) {
    $count = 1;
} else {
    $count = count(file($filepath)) + 1;
}

$member_id = "TV" . str_pad($count, 4, "0", STR_PAD_LEFT);

// Ghi vào CSV
$file = fopen($filepath, "a");
fputcsv($file, [$member_id, $name, $email, $phone, $birthday, $gender, $address]);
fclose($file);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kết quả đăng ký</title>
</head>
<body>

<h2>Đăng ký thành công!</h2>

<p><strong>Mã thành viên:</strong> <?= htmlspecialchars($member_id) ?></p>
<p><strong>Họ tên:</strong> <?= htmlspecialchars($name) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
<p><strong>Số điện thoại:</strong> <?= htmlspecialchars($phone) ?></p>
<p><strong>Ngày sinh:</strong> <?= htmlspecialchars($birthday) ?></p>
<p><strong>Giới tính:</strong> <?= htmlspecialchars($gender) ?></p>
<p><strong>Địa chỉ:</strong> <?= htmlspecialchars($address) ?></p>

<a href="register_member.php">Đăng ký thêm thành viên khác</a>

</body>
</html>
