<?php
include "../config/database.php";

$sql = "SELECT * FROM students";

$result = mysqli_query($conn,$sql);

if(!$result){
die("Lỗi SQL: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Quản lý sinh viên</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h2>Danh sách sinh viên</h2>

<a class="btn-add" href="add.php">+ Thêm sinh viên</a>
<a href="../index.php" class="btn-back">← Quay lại</a>

<table>

<tr>
<th>ID</th>
<th>Tên sinh viên</th>
<th>Lớp</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['tensv']; ?></td>

<td><?php echo $row['lop']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>
<a class="btn-edit" href="edit.php?id=<?php echo $row['id']; ?>">Sửa</a>

<a class="btn-delete"
   onclick="return confirm('Bạn có chắc muốn xoá?')"
   href="delete.php?id=<?php echo $row['id']; ?>">
Xoá

</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>