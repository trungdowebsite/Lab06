<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Thêm sách</title></head>
<body>
<h2>Thêm sách</h2>
<form method="post" action="list_books.php">
    Mã sách*: <input name="id" required><br><br>
    Tên sách*: <input name="title" required><br><br>
    Tác giả*: <input name="author" required><br><br>
    Năm XB*: <input type="number" name="year" min="1900" max="<?=date('Y')?>" required><br><br>
    Thể loại:
    <select name="category">
        <option>Giáo trình</option>
        <option>Kỹ năng</option>
        <option>Văn học</option>
        <option>Khoa học</option>
        <option>Khác</option>
    </select><br><br>
    Số lượng*: <input type="number" name="qty" min="0" required><br><br>
    <button type="submit">Lưu</button>
</form>
</body>
</html>
