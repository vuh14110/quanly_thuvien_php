<?php

include "../config/database.php";

$id = $_GET['id'];

$sql = "DELETE FROM books WHERE id=$id";

mysqli_query($conn,$sql);

header("location:index.php");

?>