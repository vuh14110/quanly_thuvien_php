<?php
$conn = new mysqli("localhost","root","","quanly_thuvien");

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['submit'])){
    $tensv = $_POST['tensv'];
    $mssv = $_POST['mssv'];
    $lop = $_POST['lop'];
    $email = $_POST['email'];

    $sql = "UPDATE students SET
            tensv='$tensv',
            mssv='$mssv',
            lop='$lop',
            email='$email'
            WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="form-container">

<h2>Sửa sinh viên</h2>

<form method="POST">

<label>Tên SV</label>
<input type="text" name="tensv" value="<?php echo $row['tensv']; ?>">

<label>MSSV</label>
<input type="text" name="mssv" value="<?php echo $row['mssv']; ?>">

<label>Lớp</label>
<input type="text" name="lop" value="<?php echo $row['lop']; ?>">

<label>Email</label>
<input type="text" name="email" value="<?php echo $row['email']; ?>">

<button class="btn-submit" type="submit" name="submit">
Cập nhật
</button>

</form>

<a class="btn-back" href="index.php">← Quay lại</a>

</div>
