<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In / Sign Up</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #2c4a8a, #00b4db);
        }

        .login-box {
            background: #f2f2f2;
            width: 380px;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .login-box h2 {
            color: #1e40af;
            margin-bottom: 20px;
            font-size: 28px;
        }

        /* Style cho thông báo lỗi */
        .error-msg {
            color: #dc2626;
            background: #fee2e2;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid #fecaca;
        }

        .input-box {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-box label {
            font-size: 14px;
            color: #374151;
            font-weight: 600;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
            outline: none;
        }

        .input-box input:focus {
            border-color: #1e40af;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #1e40af; /* Đổi màu xanh đậm cho nổi bật */
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #1e3a8a;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .links {
            margin-top: 20px;
            font-size: 13px;
        }

        .links a {
            text-decoration: none;
            color: #4b5563;
            display: block;
            margin-top: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .links a:hover {
            color: #1e40af;
            text-decoration: underline;
        }
    </style>

    <script>
        function showRegister() {
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("registerForm").style.display = "block";
        }

        function showLogin() {
            document.getElementById("registerForm").style.display = "none";
            document.getElementById("loginForm").style.display = "block";
        }
    </script>
</head>
<body>

    <div class="login-box">
        <div id="loginForm">
            <h2>Sign In</h2>

            <?php 
            if (isset($_SESSION['error'])) {
                echo '<div class="error-msg">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']); // Xóa lỗi sau khi đã hiển thị
            }
            ?>

            <form method="POST" action="checklogin.php">
                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Nhập tên đăng nhập..." required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Nhập mật khẩu..." required>
                </div>

                <button type="submit" name="btn_login" class="login-btn">Login</button>

                <div class="links">
                    <a onclick="showRegister()">Forgot password?</a>
                    <a onclick="showRegister()">Create an Account?</a>
                </div>
            </form>
        </div>

        <div id="registerForm" style="display:none;">
            <h2>Sign Up</h2>
            <form method="POST" action="register.php">
                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="input-box">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="login-btn">Register</button>
                <div class="links">
                    <a onclick="showLogin()">Back to Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>