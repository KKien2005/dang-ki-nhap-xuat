<?php
session_start();
require_once "db_module.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password_plain = $_POST["password"];
    $captcha_input = trim($_POST["captcha"]);

    // ===== Kiểm tra CAPTCHA =====
    if (!isset($_SESSION["captcha"]) || strcasecmp($captcha_input, $_SESSION["captcha"]) !== 0) {
        echo "<script>alert('Mã CAPTCHA không đúng!'); window.location='dangki.php';</script>";
        exit();
    }

    // ===== Mã hoá mật khẩu =====
    $password = password_hash($password_plain, PASSWORD_DEFAULT);

    // ===== Kết nối CSDL =====
    taoKetNoi($link);

    // ===== Kiểm tra trùng username =====
    $stmt = mysqli_prepare($link, "SELECT id FROM tbl_users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        giaiPhongBoNho($link);
        echo "<script>alert('Tên đăng nhập đã tồn tại!'); window.location='dangki.php';</script>";
        exit();
    }
    mysqli_stmt_close($stmt);

    // ===== Thêm user mới =====
    $stmt = mysqli_prepare($link, "INSERT INTO tbl_users (username, password) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        giaiPhongBoNho($link);
        echo "<script>alert('Đăng ký thành công! Hãy đăng nhập.'); window.location='dangnhap.php';</script>";
        exit();
    } else {
        mysqli_stmt_close($stmt);
        giaiPhongBoNho($link);
        echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại!'); window.location='dangki.php';</script>";
        exit();
    }
}
?>
