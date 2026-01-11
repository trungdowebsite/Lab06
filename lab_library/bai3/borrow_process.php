<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Không truy cập trực tiếp! <a href='borrow_form.php'>Quay lại</a>";
    exit;
}

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$memberId = trim($_POST['member_id'] ?? '');
$bookId   = trim($_POST['book_id'] ?? '');
$borrowDate = $_POST['borrow_date'] ?? '';
$days = (int)($_POST['days'] ?? 0);

$errors = [];

/* ===== KIỂM TRA THÀNH VIÊN ===== */
$memberExists = false;
if (($fh = fopen("../data/members.csv", "r")) !== false) {
    while (($row = fgetcsv($fh)) !== false) {
        if ($row[0] === $memberId || $row[1] === $memberId) {
            $memberExists = true;
            break;
        }
    }
    fclose($fh);
}
if (!$memberExists) $errors[] = "Mã thành viên không tồn tại";

/* ===== KIỂM TRA SÁCH ===== */
$booksFile = "../data/books.json";
$books = json_decode(file_get_contents($booksFile), true);
$bookIndex = -1;

foreach ($books as $i => $b) {
    if ($b['id'] === $bookId) {
        $bookIndex = $i;
        break;
    }
}

if ($bookIndex === -1) {
    $errors[] = "Mã sách không tồn tại";
} elseif ($books[$bookIndex]['qty'] <= 0) {
    $errors[] = "Sách đã hết";
}

if ($days < 1 || $days > 30) {
    $errors[] = "Số ngày mượn không hợp lệ";
}

if ($errors) {
    echo "<h3>Lỗi:</h3><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='borrow_form.php'>Quay lại</a>";
    exit;
}

/* ===== GHI PHIẾU MƯỢN ===== */
$borrowsFile = "../data/borrows.json";
$borrows = json_decode(file_get_contents($borrowsFile), true);

$borrowId = "PM" . time();
$dueDate = date('Y-m-d', strtotime("$borrowDate +$days days"));

$borrows[] = [
    'borrow_id' => $borrowId,
    'member_id' => $memberId,
    'book_id'   => $bookId,
    'borrow_date' => $borrowDate,
    'due_date' => $dueDate,
    'status' => 'Đang mượn'
];

file_put_contents($borrowsFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

/* ===== GIẢM SỐ LƯỢNG SÁCH ===== */
$books[$bookIndex]['qty']--;
file_put_contents($booksFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
?>

<h2>Mượn sách thành công</h2>
<ul>
    <li>Mã phiếu: <?=e($borrowId)?></li>
    <li>Mã thành viên: <?=e($memberId)?></li>
    <li>Mã sách: <?=e($bookId)?></li>
    <li>Ngày mượn: <?=e($borrowDate)?></li>
    <li>Hạn trả: <?=e($dueDate)?></li>
    <li>Trạng thái: Đang mượn</li>
</ul>

<a href="borrow_form.php">Mượn tiếp</a>
