<?php
session_start();
// Kết nối CSDL (Thay đổi thông số cho phù hợp với máy bạn)
$conn = mysqli_connect("localhost", "root", "", "user_atanm");

if (isset($_POST['btn_login'])) {
    $u = $_POST['txt_username'];
    $p = $_POST['txt_password'];

    // Truy vấn kiểm tra username và password
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $role = $row['role']; // Lấy giá trị cột 'role'

        // Phân luồng điều hướng dựa trên username cụ thể như yêu cầu của bạn:
        if ($u == 'adminV') {
            header("Location: admin1.php");
        } 
        elseif ($u == 'adminH') {
            header("Location: admin2.php");
        } 
        elseif ($u == 'adminN') {
            header("Location: admin3.php");
        } 
        else {
            echo "Đăng nhập thành công nhưng không có trang đích cho user này.";
        }
        exit();
    } else {
        echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location='login.php';</script>";
    }
}
?>