<?php
session_start();

// Kết nối database
$conn = new mysqli("localhost", "root", "", "quanly_thuvien");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        header("Location: index.php"); // chuyển sang trang chính
        exit();

    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">

<div class="login-box">

<h2>Đăng nhập hệ thống</h2>

<?php
if(isset($error)){
    echo "<p style='color:red'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Tên đăng nhập" required>

<input type="password" name="password" placeholder="Mật khẩu" required>

<button type="submit">Đăng nhập</button>

</form>

</div>

</body>
</html>