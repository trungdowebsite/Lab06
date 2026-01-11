<?php
$errors = [];
$data = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'gender' => '',
    'address' => ''
];
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Đăng ký thẻ thư viện</title></head>
<body>
<h2>Đăng ký thẻ thư viện</h2>

<form method="post" action="member_result.php">
    Họ tên*: <input type="text" name="name" required><br><br>
    Email*: <input type="email" name="email" required><br><br>
    SĐT*: <input type="text" name="phone" required><br><br>
    Ngày sinh*: <input type="date" name="dob" required><br><br>

    Giới tính:
    <input type="radio" name="gender" value="Nam">Nam
    <input type="radio" name="gender" value="Nữ">Nữ
    <input type="radio" name="gender" value="Khác">Khác
    <br><br>

    Địa chỉ:<br>
    <textarea name="address"></textarea><br><br>

    <button type="submit">Submit</button>
    <button type="reset">Reset</button>
</form>
</body>
</html>
