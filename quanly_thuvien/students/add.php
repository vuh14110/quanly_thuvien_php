<?php
$conn = new mysqli("localhost","root","","quanly_thuvien");

if(isset($_POST['submit'])){

    $tensv = $_POST['tensv'];
    $mssv = $_POST['mssv'];
    $lop = $_POST['lop'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students(tensv,mssv,lop,email)
            VALUES('$tensv','$mssv','$lop','$email')";

    $conn->query($sql);

    header("Location: index.php");
    exit();
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="form-container">

<h2>Thêm sinh viên</h2>

<form method="POST">

<label>Tên SV</label>
<input type="text" name="tensv" required>

<label>MSSV</label>
<input type="text" name="mssv" required>

<label>Lớp</label>
<input type="text" name="lop" required>

<label>Email</label>
<input type="text" name="email">

<button class="btn-submit" type="submit" name="submit">
Thêm sinh viên
</button>

</form>

<a class="btn-back" href="index.php">← Quay lại</a>

</div>