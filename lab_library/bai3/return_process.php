<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không truy cập trực tiếp! <a href='return_form.php'>Quay lại</a>";
    exit;
}

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$borrowId = trim($_POST['borrow_id'] ?? '');
$returnDate = $_POST['return_date'] ?? '';

$borrowsFile = "../data/borrows.json";
$booksFile = "../data/books.json";

$borrows = json_decode(file_get_contents($borrowsFile), true);
$books = json_decode(file_get_contents($booksFile), true);

$found = false;

foreach ($borrows as &$b) {
    if ($b['borrow_id'] === $borrowId && $b['status'] === 'Đang mượn') {
        $found = true;
        $b['status'] = 'Đã trả';
        $b['return_date'] = $returnDate;

        foreach ($books as &$book) {
            if ($book['id'] === $b['book_id']) {
                $book['qty']++;
                break;
            }
        }
        break;
    }
}

if (!$found) {
    echo "Phiếu không tồn tại hoặc đã trả! <a href='return_form.php'>Quay lại</a>";
    exit;
}

file_put_contents($borrowsFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
?>

<h2>Trả sách thành công</h2>
<ul>
    <li>Mã phiếu: <?=e($borrowId)?></li>
    <li>Ngày trả: <?=e($returnDate)?></li>
    <li>Trạng thái: Đã trả</li>
</ul>

<a href="return_form.php">Trả tiếp</a>
