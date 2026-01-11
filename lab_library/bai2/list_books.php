<?php
$file = "../data/books.json";
$books = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    foreach ($books as $b) {
        if ($b['id'] === $id) {
            die("Trùng mã sách! <a href='add_book.php'>Quay lại</a>");
        }
    }
    $books[] = $_POST;
    file_put_contents($file, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function e($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Danh sách sách</h2>
<table border="1">
<tr><th>Mã</th><th>Tên</th><th>Tác giả</th><th>Năm</th><th>Thể loại</th><th>SL</th></tr>
<?php foreach ($books as $b): ?>
<tr>
<td><?=e($b['id'])?></td>
<td><?=e($b['title'])?></td>
<td><?=e($b['author'])?></td>
<td><?=e($b['year'])?></td>
<td><?=e($b['category'])?></td>
<td><?=e($b['qty'])?></td>
</tr>
<?php endforeach ?>
</table>
