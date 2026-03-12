<?php

$conn = new mysqli("localhost","root","","quanly_thuvien");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['submit'])){

$tensach = $_POST['tensach'];
$tacgia = $_POST['tacgia'];
$namxb = $_POST['namxb'];
$soluong = $_POST['soluong'];

$sql = "UPDATE books SET
tensach='$tensach',
tacgia='$tacgia',
namxb='$namxb',
soluong='$soluong'
WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
exit();

}

?>

<link rel="stylesheet" href="../css/style.css">

<div class="form-container">

<h2>Sửa Sách</h2>

<form method="POST">

<label>Tên Sách</label>
<input type="text" name="tensach" value="<?php echo $row['tensach']; ?>">

<label>Tác Giả</label>
<input type="text" name="tacgia" value="<?php echo $row['tacgia']; ?>">

<label>Năm XB</label>
<input type="text" name="namxb" value="<?php echo $row['namxb']; ?>">

<label>Số Lượng</label>
<input type="text" name="soluong" value="<?php echo $row['soluong']; ?>">

<button class="btn-submit" type="submit" name="submit">
Cập Nhật
</button>

</form>

<a class="btn-back" href="index.php">← Quay lại</a>

</div>