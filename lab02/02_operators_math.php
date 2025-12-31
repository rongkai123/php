<?php
// Input: bán kính r (GET)
// Output: chu vi và diện tích hình tròn

$r = $_GET['r'] ?? '';
$pi = 3.14;

$chuVi = '';
$dienTich = '';

if ($r !== '') {
    $chuVi = 2 * $pi * $r;
    $dienTich = $pi * $r * $r;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hình tròn</title>
</head>
<body>

<h2>Tính chu vi & diện tích hình tròn</h2>

<form method="get">
    Bán kính:
    <input type="number" name="r" required>
    <br><br>
    <button type="submit">Tính</button>
</form>

<?php if ($r !== ''): ?>
    <hr>
    Bán kính: <?= $r ?> <br>
    Chu vi: <?= $chuVi ?> <br>
    Diện tích: <?= $dienTich ?>
<?php endif; ?>

</body>
</html>
