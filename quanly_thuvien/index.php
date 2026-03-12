<?php

include "config/database.php";

$sinhvien = mysqli_query($conn,"SELECT COUNT(*) as total FROM students");
$row_sv = mysqli_fetch_assoc($sinhvien);

$sach = mysqli_query($conn,"SELECT COUNT(*) as total FROM books");
$row_sach = mysqli_fetch_assoc($sach);

$muon = mysqli_query($conn,"SELECT COUNT(*) as total FROM borrow");
$row_muon = mysqli_fetch_assoc($muon);
?>

<!DOCTYPE html>
<html>
<head>

<title>Quản lý thư viện</title>
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="navbar">

<div class="logo">
📚 QUẢN LÝ THƯ VIỆN
</div>

<div class="menu">
<a href="index.php">Trang chủ</a>
<a href="students/index.php">Sinh viên</a>
<a href="books/index.php">Sách</a>
<a href="borrow/index.php">Mượn sách</a>
<a href="logout.php">Đăng xuất</a>
</div>

</div>

<!-- Ảnh thư viện -->
<div class="library-banner">
<h1></h1>
</div>

<div class="container">

<h2>Dashboard</h2>

<div class="cards">

<div class="card">
<h3>👨‍🎓 Sinh viên</h3>
<p><?php echo $row_sv['total']; ?></p>
</div>

<div class="card">
<h3>📚 Sách</h3>
<p><?php echo $row_sach['total']; ?></p>
</div>

<div class="card">
<h3>📖 Đang mượn</h3>
<p><?php echo $row_muon['total']; ?></p>
</div>

</div>

</div>

</body>
</html>