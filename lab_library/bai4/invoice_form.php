<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tạo hóa đơn bán hàng</title>
</head>
<body>
<h2>HÓA ĐƠN BÁN HÀNG</h2>

<form method="post" action="invoice_result.php">
    <fieldset>
        <legend>Thông tin khách hàng</legend>
        Họ tên: <input type="text" name="customer_name"><br><br>
        Email: <input type="email" name="email"><br><br>
        Số điện thoại*: <input type="text" name="phone" required>
    </fieldset>

    <br>

    <fieldset>
        <legend>Danh sách hàng hóa</legend>
        <?php for ($i = 0; $i < 3; $i++): ?>
            <p>
                Tên hàng: <input type="text" name="items[<?= $i ?>][name]">
                SL: <input type="number" name="items[<?= $i ?>][qty]" min="0">
                Đơn giá: <input type="number" name="items[<?= $i ?>][price]" min="0">
            </p>
        <?php endfor; ?>
    </fieldset>

    <br>

    Giảm giá (%): <input type="number" name="discount" min="0" max="30" value="0"><br><br>
    VAT (%): <input type="number" name="vat" min="0" max="15" value="0"><br><br>

    Phương thức thanh toán:
    <input type="radio" name="payment" value="Tiền mặt" checked> Tiền mặt
    <input type="radio" name="payment" value="Chuyển khoản"> Chuyển khoản
    <br><br>

    <button type="submit">Tạo hóa đơn</button>
</form>
</body>
</html>
