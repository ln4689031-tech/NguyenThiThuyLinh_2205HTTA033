<?php
// upload.php
$target_dir = "upload/"; // đường dẫn đến thư mục upload

if (isset($_FILES['fileupload']) && $_FILES['fileupload']['error'] == 0) {
    $target_file = basename($_FILES['fileupload']['name']);
    $file_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION)); // Lấy ra phần mở rộng
    $allow_file_type = ["jpg", "pdf", "docx", "txt"]; // Các loại cho phép
    $file_name = $target_dir . $target_file;

    if (in_array($file_ext, $allow_file_type)) {
        if (file_exists($file_name)) {
            echo "File đã tồn tại <br>";
        } else {
            if (move_uploaded_file($_FILES["fileupload"]["tmp_name"], $file_name)) {
                echo "Upload file thành công <br>";
            } else {
                echo "Có lỗi khi upload file <br>";
            }
        }
    } else {
        echo "Upload file không thành công (loại file không được phép) <br>";
    }
} else {
    echo "Chưa chọn file hoặc có lỗi khi upload <br>";
}

echo '<a href="test.php">Quay lại</a>';
?>
