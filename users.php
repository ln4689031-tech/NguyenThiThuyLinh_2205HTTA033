<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, email, created_at) VALUES (?, ?, ?, ?)";

        // Thực hiện insert
        $db = new DbHelper();
        try {
            $last_id = $db->insert($sql, [$username, $hashedPassword, $email, date('Y-m-d H:i:s')]);
            $message = "Đăng ký thành công! ID: $last_id <a href='login.php'>Đăng nhập</a>";
        } catch (PDOException $e) {
            $message = "Lỗi: " . $e->getMessage();
        }
    } else {
        $message = "Vui lòng nhập đầy đủ thông tin!";
    }
} else {
    $message = '';
}

// Lưu message vào session hoặc GET để hiển thị ở form nếu muốn
header("Location: register.php?msg=" . urlencode($message));
exit;
?>