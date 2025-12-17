<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aroma Style</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

  <!-- Header -->
  <header class="bg-primary text-white py-3">
    <div class="container d-flex justify-content-between align-items-center">
      <h2 class="mb-0 fw-bold">Linh shop</h2>
      <nav>
        <a href="#" class="text-white mx-3 text-decoration-none">Trang Chủ</a>
        <a href="#" class="text-white mx-3 text-decoration-none">Sản Phẩm</a>
        <a href="#" class="text-white mx-3 text-decoration-none">Giới Thiệu</a>
        <a href="#" class="text-white mx-3 text-decoration-none">Liên Hệ</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="container flex-grow-1 my-4" style="min-height:70vh;">
    <div class="row g-4">
      
      <!-- Sidebar trái -->
      <aside class="col-md-3">
        <div class="bg-white p-3 rounded shadow-sm">
          <h5 class="text-primary">Danh Mục</h5>
          <ul class="list-unstyled mt-3">
            <li><a href="#" class="text-dark d-block py-1">Áo Sơ Mi</a></li>
            <li><a href="#" class="text-dark d-block py-1">Váy Nữ</a></li>
            <li><a href="#" class="text-dark d-block py-1">Quần Jean</a></li>
            <li><a href="#" class="text-dark d-block py-1">Blazer</a></li>
            <li><a href="#" class="text-dark d-block py-1">Đồ Thể Thao</a></li>
          </ul>
        </div>
      </aside>

      <!-- Nội dung chính -->
      <section class="col-md-6">
        <h3 class="text-primary mb-3">Sản Phẩm Mới</h3>
        <div class="row row-cols-2 row-cols-md-3 g-3">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="https://via.placeholder.com/200x250" class="card-img-top" alt="Váy 1">
              <div class="card-body text-center">
                <h6 class="card-title">Váy Công Sở</h6>
                <p class="text-danger fw-bold">390.000 VND</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="https://via.placeholder.com/200x250" class="card-img-top" alt="Áo sơ mi">
              <div class="card-body text-center">
                <h6 class="card-title">Áo Sơ Mi Trắng</h6>
                <p class="text-danger fw-bold">290.000 VND</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="https://via.placeholder.com/200x250" class="card-img-top" alt="Quần jean">
              <div class="card-body text-center">
                <h6 class="card-title">Quần Jean Slimfit</h6>
                <p class="text-danger fw-bold">450.000 VND</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Sidebar phải -->
      <aside class="col-md-3">
        <div class="bg-white p-3 rounded shadow-sm">
          <h5 class="text-primary">Tin Tức</h5>
          <p>✨ Giảm giá 50% bộ sưu tập Thu 2025.</p>
          <p>👗 Ra mắt BST Dạ Hội mới.</p>
          <p>🚚 Freeship toàn quốc cho đơn từ 500k.</p>
        </div>
      </aside>

    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <p class="mb-1">© 2025 Aroma Style | Thời Trang Phong Cách Đơn Giản</p>
    <p class="mb-0">Địa chỉ: 112 Xuân Đỉnh, Bắc Từ Liêm, Hà Nội | Hotline: 0935 124 046</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>