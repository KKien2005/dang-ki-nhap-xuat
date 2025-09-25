<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <h1>Xin chào, <?php echo $_SESSION['username']; ?>!</h1>
        <h2>Bạn đã đăng nhập thành công</h2>
        <a href="dangxuat.php" class="btn btn-danger">Đăng xuất</a>
    </div>
</body>
</html>
