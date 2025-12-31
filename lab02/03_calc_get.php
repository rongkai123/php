<?php
// Input: a, b, op (GET)
// Output: kết quả phép tính

$a  = $_GET['a'] ?? '';
$b  = $_GET['b'] ?? '';
$op = $_GET['op'] ?? '+';

$result = '';
$error = '';

if ($a !== '' && $b !== '') {
    switch ($op) {
        case '+': $result = $a + $b; break;
        case '-': $result = $a - $b; break;
        case '*': $result = $a * $b; break;
        case '/':
            if ($b == 0) $error = "Không thể chia cho 0";
            else $result = $a / $b;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Máy tính GET</title>
</head>
<body>

<h2>Máy tính đơn giản</h2>

<form method="get">
    a: <input type="number" name="a" required>
    <br><br>
    b: <input type="number" name="b" required>
    <br><br>

    Phép tính:
    <select name="op">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <br><br>

    <button type="submit">Tính</button>
</form>

<?php if ($result !== '' || $error): ?>
    <hr>
    <?= $error ? "<b style='color:red'>$error</b>" : "Kết quả:$a  $op  $b = $result" ?>
<?php endif; ?>

</body>
</html>
