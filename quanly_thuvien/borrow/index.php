<?php
include "../config/database.php";

$sql = "SELECT borrow.id,
        students.tensv,
        books.tensach,
        borrow.ngaymuon,
        borrow.ngaytra
        FROM borrow
        LEFT JOIN students ON borrow.student_id = students.id
        LEFT JOIN books ON borrow.book_id = books.id";

$result = mysqli_query($conn,$sql);

if(!$result){
die("Lỗi SQL: ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Quản lý mượn sách</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h2>Danh sách mượn sách</h2>

<a href="add.php" class="btn-add">+ Thêm Mượn Sách</a>
<a href="../index.php" class="btn-back">← Quay lại</a>

<table>

<tr>
<th>ID</th>
<th>Sinh viên</th>
<th>Tên sách</th>
<th>Ngày mượn</th>
<th>Ngày trả</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['tensv']; ?></td>

<td><?php echo $row['tensach']; ?></td>

<td><?php echo $row['ngaymuon']; ?></td>

<td><?php echo $row['ngaytra']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">
Sửa
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" 
class="btn-delete"
onclick="return confirm('Bạn có chắc muốn xoá?')">
Xoá
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>