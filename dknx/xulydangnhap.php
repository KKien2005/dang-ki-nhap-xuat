<?php
session_start();
require_once "db_module.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    taoKetNoi($link);

    // Truy vấn bảng tbl_users (phải trùng với bên đăng ký)
    $result = chayTruyVanTraVeDL($link, "SELECT * FROM tbl_users WHERE username='$username'");

    if ($result && $row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["user"] = $row["username"];
            header("Location: home.php");
            exit();
        } else {
            echo "<script>alert('Sai mật khẩu!'); window.location='dangnhap.php';</script>";
        }
    } else {
        echo "<script>alert('Tên đăng nhập không tồn tại!'); window.location='dangnhap.php';</script>";
    }

    giaiPhongBoNho($link, $result);
}
?>
