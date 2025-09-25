<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function reloadCaptcha() {
            document.getElementById("captcha-frame").src = "captcha.php?" + Date.now();
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg rounded-4">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
                        <form action="xulydangki.php" method="POST">
                            <div class="mb-3">
                                <label>Tên đăng nhập</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Mật khẩu</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <!-- CAPTCHA -->
                            <div class="mb-3">
                                <label>Nhập mã CAPTCHA</label>
                                <div class="d-flex align-items-center">
                                    <input type="text" name="captcha" class="form-control me-2" required>
                                    <iframe src="captcha.php" id="captcha-frame" 
                                            style="border:1px solid #ddd; height:50px; width:150px; cursor:pointer;" 
                                            title="captcha" onclick="reloadCaptcha()"></iframe>
                                </div>
                                <small class="text-muted">Bấm vào ô CAPTCHA để đổi mã khác</small>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Đăng ký</button>
                        </form>
                        <p class="text-center mt-3">Đã có tài khoản? 
                            <a href="dangnhap.php">Đăng nhập ngay</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
