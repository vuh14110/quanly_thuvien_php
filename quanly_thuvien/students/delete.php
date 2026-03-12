<?php

$conn = new mysqli("localhost","root","","quanly_thuvien");

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
exit();

?>