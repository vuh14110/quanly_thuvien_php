<?php

$conn = new mysqli("localhost","root","","quanly_thuvien");

if(isset($_POST['submit'])){

$student_id = $_POST['student_id'];
$book_id = $_POST['book_id'];
$ngay_muon = $_POST['ngay_muon'];
$ngay_tra = $_POST['ngay_tra'];

$sql = "INSERT INTO borrow(student_id,book_id,ngay_muon,ngay_tra)
VALUES('$student_id','$book_id','$ngay_muon','$ngay_tra')";

$conn->query($sql);

header("Location: index.php");
exit();

}

?>

<link rel="stylesheet" href="../css/style.css">

<div class="form-container">

<h2>Thêm Mượn Sách</h2>

<form method="POST">

<label>Sinh viên</label>
<select name="student_id">

<?php
$sv = $conn->query("SELECT * FROM students");
while($s = $sv->fetch_assoc()){
echo "<option value='{$s['id']}'>{$s['tensv']}</option>";
}
?>

</select>

<label>Sách</label>
<select name="book_id">

<?php
$book = $conn->query("SELECT * FROM books");
while($b = $book->fetch_assoc()){
echo "<option value='{$b['id']}'>{$b['tensach']}</option>";
}
?>

</select>

<label>Ngày mượn</label>
<input type="date" name="ngay_muon">

<label>Ngày trả</label>
<input type="date" name="ngay_tra">

<button class="btn-submit" type="submit" name="submit">
Thêm
</button>

</form>

<a class="btn-back" href="index.php">← Quay lại</a>

</div>