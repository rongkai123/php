<!DOCTYPE html>
<html>
<head>
    <title>Tạo hóa đơn bán hàng</title>
</head>
<body>

<h2>TẠO HÓA ĐƠN BÁN HÀNG</h2>

<?php
// Hiện lỗi nếu có
if (isset($_GET['error'])) {
    echo "<p style='color:red'>" . htmlspecialchars($_GET['error']) . "</p>";
}
?>

<form action="invoice_process.php" method="POST">

    <h3>Thông tin khách hàng</h3>

    Họ tên:<br>
    <input type="text" name="ten_kh" required><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Số điện thoại:<br>
    <input type="text" name="sdt" required><br><br>

    <h3>Danh sách hàng hóa (3 dòng)</h3>

    <table border="1" cellpadding="5">
        <tr>
            <th>Tên hàng</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
        </tr>

        <?php for ($i = 1; $i <= 3; $i++): ?>
        <tr>
            <td><input type="text" name="item_name[]" ></td>
            <td><input type="number" name="item_qty[]" min="0"></td>
            <td><input type="number" name="item_price[]" min="0"></td>
        </tr>
        <?php endfor; ?>
    </table>

    <br>

    Giảm giá (%):<br>
    <input type="number" name="discount" min="0" max="30" value="0"><br><br>

    VAT (%):<br>
    <input type="number" name="vat" min="0" max="15" value="0"><br><br>

    Phương thức thanh toán:<br>
    <input type="radio" name="payment" value="Tien mat" checked> Tiền mặt
    <input type="radio" name="payment" value="Chuyen khoan"> Chuyển khoản
    <br><br>

    <button type="submit">Tạo hóa đơn</button>

</form>

</body>
</html>
