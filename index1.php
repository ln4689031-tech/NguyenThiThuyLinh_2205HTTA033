<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chào mừng bạn đến với lớp học</title>
    <style>
        .error {
            color: red;
        }
        b {
            color: green;
		}
		#uid{
			align:center;
			color: blue;
		}
	</style>
</head>
<body>
<?php
    $username = $email = "";
    $nameerr = $emailerr = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
    if (empty($_POST['username'])) {
        $nameerr = "* Name is Required";
    } else {
        $username = $_POST['username'];
    }

    if (empty($_POST['email'])) {
        $emailerr = "* Email is Required";
    } else {
        $email = $_POST['email'];
    }

    // Ví dụ có thể kiểm tra thêm password
    if (empty($_POST['password'])) {
        $passerr = "* Password is Required";
    } else {
        $password = $_POST['password'];
    }
}

function check($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
    