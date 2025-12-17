  <!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Thêm Người Dùng Mới</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-sm-5 p-4 border rounded bg-light shadow">
		<h2 class="text-center mb-4">Thêm Người Dùng Mới</h2>
    	<form method="post" action="insert_user.php" class="needs-validation" novalidate>
			<div class="mb-3">
			  <label for="username" class="form-label">Tên đăng nhập</label>
			  <input type="text" class="form-control" id="username" name="username" placeholder="Nhập username" required>
			  <div class="invalid-feedback">Vui lòng nhập username.</div>
			</div>
			<div class="mb-3">
			  <label for="email" class="form-label">Email</label>
			  <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email">
			  <div class="invalid-feedback">Email không hợp lệ.</div>
			</div>
			<div class="mb-3">
			  <label for="password" class="form-label">Mật khẩu</label>
			  <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu" required>
			  <div class="invalid-feedback">Vui lòng nhập mật khẩu.</div>
			</div>
			<button type="submit" class="btn btn-primary w-100">Thêm Người Dùng</button>
		</form>
	</div>
  </div>

	<script src="js/bootstrap.min.js"></script>
</body>
</html>