<?php
include "../config/database.php";

if(isset($_POST['add'])){

$title = $_POST['title'];
$author = $_POST['author'];
$category = $_POST['category'];
$quantity = $_POST['quantity'];

$sql = "INSERT INTO books(title,author,category,quantity)
VALUES('$title','$author','$category','$quantity')";

mysqli_query($conn,$sql);

header("location:index.php");

}
?>

<link rel="stylesheet" href="../css/style.css">

<h2>Thêm Sách</h2>

<form method="POST">

<input type="text" name="title" placeholder="Tên sách">

<input type="text" name="author" placeholder="Tác giả">

<input type="text" name="category" placeholder="Thể loại">

<input type="number" name="quantity" placeholder="Số lượng">

<button name="add">Thêm</button>

</form>