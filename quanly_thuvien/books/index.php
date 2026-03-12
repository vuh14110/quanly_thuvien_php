<?php
include "../config/database.php";

$sql = "SELECT * FROM books";
$result = mysqli_query($conn,$sql);
?>

<link rel="stylesheet" href="../css/style.css">

<div class="container">

<h2>Danh Sách Sách</h2>

<a href="add.php" class="btn-add">+ Thêm Sách</a>
<a href="../index.php" class="btn-back">← Quay lại</a>

<table>

<tr>
<th>ID</th>
<th>Tên Sách</th>
<th>Tác Giả</th>
<th>Năm Xuất Bản</th>
<th>Số Lượng</th>
<th>Hành Động</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['tensach']; ?></td>
<td><?php echo $row['tacgia']; ?></td>
<td><?php echo $row['namxb']; ?></td>
<td><?php echo $row['soluong']; ?></td>

<td>


    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Sửa</a>

    <a href="delete.php?id=<?php echo $row['id']; ?>" 
       class="btn-delete"
       onclick="return confirm('Bạn có chắc muốn xoá sách này?')">
       Xoá
    </a>

</td>

</tr>

<?php } ?>

</table>

</div>