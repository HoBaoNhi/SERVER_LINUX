<?php
session_start();

// Kết nối database
$conn = new mysqli("localhost", "root", "", "user_ATANM");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ form
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Kiểm tra rỗng
if (empty($username) || empty($password)) {
    echo "Vui lòng nhập đầy đủ thông tin!";
    exit();
}

// Truy vấn kiểm tra tài khoản
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Lưu session để sử dụng ở các trang sau
    $_SESSION['username'] = $row['username'];
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['role'] = $row['role'];

    // Điều hướng theo yêu cầu mới
    $user = $row['username'];
    if ($user == 'adminV' || $user == 'adminH' || $user == 'adminN') {
        // Cả 3 user này đều chuyển đến trang welcome.php
        header("Location: welcome.php");
    } else {
        // Các user khác (nếu có) về trang chung
        header("Location: dashboard.php");
    }
    exit();

} else {
    echo "<script>alert('Sai tài khoản hoặc mật khẩu!'); window.location='login.php';</script>";
}

$stmt->close();
$conn->close();
?>