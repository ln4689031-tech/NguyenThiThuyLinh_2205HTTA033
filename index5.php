<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    // Khi user đã submit form
    $username = htmlspecialchars($_POST['username']); // chống XSS
    echo '
    <div class="container d-flex justify-content-center align-items-center vh-100">
      <div class="card shadow p-5 text-center">
        <h2>Xin chào, ' . $username . '!</h2>
      </div>
    </div>';
} else {
    // Hiển thị form đăng nhập
    echo '
    <div class="container d-flex justify-content-center align-items-center vh-100">
      <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Đăng nhập</h3>
        <form method="POST">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>';
}
?>

</body>
</html>
