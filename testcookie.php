<?php
/*
COOKIES
- Kích thước tối đa: 4KB
- Lưu thông tin người dùng, trải nghiệm người dùng
- Lưu trên máy người dùng (trình duyệt)
- Dạng: key => value
*/

// ================== SET COOKIE (CÁCH HIỆN ĐẠI) ==================
setcookie(
    "username",          // name
    "Nguyễn Văn A",      // value
    time() + 3600,       // expires (1 giờ)
    "/myweb"             // path
);

// ================== KIỂM TRA COOKIE ==================
if (isset($_COOKIE["username"])) {
    echo "Xin chào bạn " . htmlspecialchars($_COOKIE["username"]);
} else {
    echo "Không có cookies!";
}

// ================== XOÁ COOKIE (KHI CẦN) ==================
// setcookie("username", "", time() - 3600, "/myweb");
?>