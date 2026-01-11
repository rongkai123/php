<?php

// ================= LẤY DỮ LIỆU ======================
$ten = trim($_POST['ten_kh']);
$email = trim($_POST['email']);
$sdt = trim($_POST['sdt']);

$itemNames = $_POST['item_name'];
$itemQtys = $_POST['item_qty'];
$itemPrices = $_POST['item_price'];

$discount = intval($_POST['discount']);
$vat = intval($_POST['vat']);
$payment = $_POST['payment'];

// ================= VALIDATE ==========================

// Kiểm tra ít nhất 1 mặt hàng hợp lệ
$validItem = false;
for ($i = 0; $i < 3; $i++) {
    if (!empty($itemNames[$i]) && $itemQtys[$i] > 0 && $itemPrices[$i] > 0) {
        $validItem = true;
        break;
    }
}

if (!$validItem) {
    header("Location: invoice_form.php?error=Phải có ít nhất 1 mặt hàng hợp lệ!");
    exit;
}

// ================= TÍNH TOÁN ==========================
$items = [];
$subtotal = 0;

for ($i = 0; $i < 3; $i++) {
    $name = trim($itemNames[$i]);
    $qty = (int)$itemQtys[$i];
    $price = (int)$itemPrices[$i];

    if ($name !== "" && $qty > 0 && $price > 0) {
        $total = $qty * $price;
        $subtotal += $total;

        $items[] = [
            "name" => $name,
            "qty" => $qty,
            "price" => $price,
            "total" => $total
        ];
    }
}

$discountAmount = $subtotal * ($discount / 100);
$afterDiscount = $subtotal - $discountAmount;

$vatAmount = $afterDiscount * ($vat / 100);
$grandTotal = $afterDiscount + $vatAmount;

// ================= LƯU JSON ==========================
$invoiceData = [
    "customer" => [
        "name" => $ten,
        "email" => $email,
        "phone" => $sdt
    ],
    "items" => $items,
    "discount" => $discount,
    "vat" => $vat,
    "payment" => $payment,
    "subtotal" => $subtotal,
    "discount_amount" => $discountAmount,
    "vat_amount" => $vatAmount,
    "grand_total" => $grandTotal
];

$timestamp = time();
$folder = "data/invoices";

if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

$filePath = "$folder/invoice_$timestamp.json";
file_put_contents($filePath, json_encode($invoiceData, JSON_PRETTY_PRINT));

?>
<!DOCTYPE html>
<html>
<head>
    <title>Hóa đơn</title>
</head>
<body>

<h2>HÓA ĐƠN BÁN HÀNG</h2>

<h3>Thông tin khách hàng</h3>
<p><strong>Họ tên:</strong> <?= htmlspecialchars($ten) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
<p><strong>SĐT:</strong> <?= htmlspecialchars($sdt) ?></p>
<p><strong>Thanh toán:</strong> <?= htmlspecialchars($payment) ?></p>

<h3>Chi tiết hóa đơn</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Mặt hàng</th>
        <th>SL</th>
        <th>Đơn giá</th>
        <th>Thành tiền</th>
    </tr>

    <?php foreach ($items as $it): ?>
    <tr>
        <td><?= htmlspecialchars($it["name"]) ?></td>
        <td><?= $it["qty"] ?></td>
        <td><?= number_format($it["price"]) ?>đ</td>
        <td><?= number_format($it["total"]) ?>đ</td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Tổng kết</h3>
<p>Tạm tính: <?= number_format($subtotal) ?>đ</p>
<p>Giảm giá (<?= $discount ?>%): -<?= number_format($discountAmount) ?>đ</p>
<p>VAT (<?= $vat ?>%): +<?= number_format($vatAmount) ?>đ</p>

<h2>Tổng thanh toán: <?= number_format($grandTotal) ?>đ</h2>

<p>File hóa đơn đã lưu: <b><?= $filePath ?></b></p>

</body>
</html>
