<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không truy cập trực tiếp! <a href='invoice_form.php'>Quay lại</a>";
    exit;
}

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$name  = trim($_POST['customer_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$items = $_POST['items'] ?? [];
$discount = (int)($_POST['discount'] ?? 0);
$vat = (int)($_POST['vat'] ?? 0);
$payment = $_POST['payment'] ?? '';

$errors = [];

/* ===== VALIDATE KHÁCH ===== */
if (!preg_match('/^\d{9,11}$/', $phone)) {
    $errors[] = "Số điện thoại không hợp lệ (9–11 số)";
}

/* ===== VALIDATE HÀNG HÓA ===== */
$validItems = [];
$subtotal = 0;

foreach ($items as $item) {
    $iname = trim($item['name'] ?? '');
    $qty = (int)($item['qty'] ?? 0);
    $price = (int)($item['price'] ?? 0);

    if ($iname !== '' && $qty > 0 && $price > 0) {
        $amount = $qty * $price;
        $subtotal += $amount;
        $validItems[] = [
            'name' => $iname,
            'qty' => $qty,
            'price' => $price,
            'amount' => $amount
        ];
    }
}

if (count($validItems) === 0) {
    $errors[] = "Phải có ít nhất 1 dòng hàng hợp lệ";
}

if ($discount < 0 || $discount > 30) {
    $errors[] = "Giảm giá không hợp lệ";
}

if ($vat < 0 || $vat > 15) {
    $errors[] = "VAT không hợp lệ";
}

if ($errors) {
    echo "<h3>Lỗi:</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='invoice_form.php'>Quay lại</a>";
    exit;
}

/* ===== TÍNH TIỀN ===== */
$discountAmount = $subtotal * $discount / 100;
$afterDiscount = $subtotal - $discountAmount;
$vatAmount = $afterDiscount * $vat / 100;
$total = $afterDiscount + $vatAmount;

/* ===== LƯU FILE ===== */
$invoice = [
    'customer' => [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ],
    'items' => $validItems,
    'subtotal' => $subtotal,
    'discount_percent' => $discount,
    'discount_amount' => $discountAmount,
    'vat_percent' => $vat,
    'vat_amount' => $vatAmount,
    'total' => $total,
    'payment' => $payment,
    'created_at' => date('Y-m-d H:i:s')
];

$filename = "../data/invoices/invoice_" . time() . ".json";
file_put_contents($filename, json_encode($invoice, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn</title>
</head>
<body>
<h2>HÓA ĐƠN BÁN HÀNG</h2>

<p>
    Khách hàng: <?=e($name)?><br>
    Email: <?=e($email)?><br>
    SĐT: <?=e($phone)?><br>
    Thanh toán: <?=e($payment)?>
</p>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>Mặt hàng</th>
    <th>SL</th>
    <th>Đơn giá</th>
    <th>Thành tiền</th>
</tr>
<?php foreach ($validItems as $it): ?>
<tr>
    <td><?=e($it['name'])?></td>
    <td><?=e($it['qty'])?></td>
    <td><?=number_format($it['price'])?> VND</td>
    <td><?=number_format($it['amount'])?> VND</td>
</tr>
<?php endforeach; ?>
</table>

<br>

<p>
    Tạm tính: <b><?=number_format($subtotal)?> VND</b><br>
    Giảm giá (<?=$discount?>%): -<?=number_format($discountAmount)?> VND<br>
    VAT (<?=$vat?>%): +<?=number_format($vatAmount)?> VND<br>
    <hr>
    <b>TỔNG THANH TOÁN: <?=number_format($total)?> VND</b>
</p>

<p><i>Hóa đơn đã được lưu vào file.</i></p>
<a href="invoice_form.php">Tạo hóa đơn mới</a>
</body>
</html>
