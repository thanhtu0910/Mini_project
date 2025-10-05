<?php
include "../Model/connectDB.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'] ?? null;
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if ($name && $email && $password) {
        $user = new User();
        $success = $user->insert($name, $email, $password);

        if ($success) {
            echo "<script>alert('Đăng ký thành công!'); 
            window.location.href='../View/success.php?name=" . urlencode($name) . "';
            </script>";
        } else {
            echo "<script>alert('Đăng ký thất bại!'); window.location.href='../View/index.php';</script>";
        }
    } else {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!'); window.location.href='../View/index.php';</script>";
    }
}
