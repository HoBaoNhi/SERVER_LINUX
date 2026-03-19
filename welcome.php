<?php
session_start();

// Kiểm tra nếu chưa đăng nhập thì đá về trang login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg,#2c4a8a,#00b4db);
            color: white;
            font-family: Arial, sans-serif;
        }
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 50px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        h1 { font-size: 48px; }
        a { color: #fff; text-decoration: underline; margin-top: 20px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Xin chào các bạn!</h1>
        <p>Bạn đang đăng nhập với tài khoản: <strong><?php echo $_SESSION['username']; ?></strong></p>
        <a href="index.html">Đăng xuất</a>
    </div>
</body>
</html>