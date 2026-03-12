<?php
$conn = new mysqli("localhost","root","","quanly_thuvien");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$result = $conn->query("SELECT * FROM borrow WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $ngay_muon = $_POST['ngay_muon'];
    $ngay_tra = $_POST['ngay_tra'];

    $sql = "UPDATE borrow SET
            student_id='$student_id',
            book_id='$book_id',
            ngay_muon='$ngay_muon',
            ngay_tra='$ngay_tra'
            WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
    exit();
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="form-container">

<h2>Sửa Mượn Sách</h2>

<form method="POST">

<label>Sinh viên</label>
<select name="student_id" required>
<?php
$sv = $conn->query("SELECT * FROM students");
while($s = $sv->fetch_assoc()){
    $selected = ($s['id'] == $row['student_id']) ? "selected" : "";
    echo "<option value='{$s['id']}' $selected>{$s['tensv']}</option>";
}
?>
</select>

<label>Sách</label>
<select name="book_id" required>
<?php
$book = $conn->query("SELECT * FROM books");
while($b = $book->fetch_assoc()){
    $selected = ($b['id'] == $row['book_id']) ? "selected" : "";
    echo "<option value='{$b['id']}' $selected>{$b['tensach']}</option>";
}
?>
</select>

<label>Ngày mượn</label>
<input type="date" name="ngaymuon" value="<?= $row['ngaymuon'] ?>" required>

<label>Ngày trả</label>
<input type="date" name="ngaytra" value="<?= $row['ngaytra'] ?>" required>

<button class="btn-submit" type="submit" name="submit">
Cập nhật
</button>

</form>

<a class="btn-back" href="index.php">← Quay lại</a>

</div>