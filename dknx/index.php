<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập / Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <!-- Form Đăng nhập -->
                <div class="card shadow mb-4">
                    <div class="card-header text-center bg-primary text-white">
                        <h4>Đăng nhập</h4>
                    </div>
                    <div class="card-body">
                        <form id="loginForm">
                            <div class="mb-3">
                                <label for="loginUsername" class="form-label">Tên tài khoản</label>
                                <input type="text" class="form-control" id="loginUsername" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="loginPassword" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                        </form>
                        <div id="loginMsg" class="mt-3 text-danger text-center"></div>
                    </div>
                </div>

                <!-- Form Đăng ký -->
                <div class="card shadow">
                    <div class="card-header text-center bg-success text-white">
                        <h4>Đăng ký</h4>
                    </div>
                    <div class="card-body">
                        <form id="registerForm">
                            <div class="mb-3">
                                <label for="regUsername" class="form-label">Tên tài khoản</label>
                                <input type="text" class="form-control" id="regUsername" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="regEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="regEmail" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="regPassword" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="regPassword" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="regPassword2" class="form-label">Nhập lại mật khẩu</label>
                                <input type="password" class="form-control" id="regPassword2" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Đăng ký</button>
                        </form>
                        <div id="registerMsg" class="mt-3 text-danger text-center"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Xử lý đăng nhập
    $("#loginForm").submit(function(e){
        e.preventDefault();
        $.post("xulydangnhap.php", $(this).serialize(), function(data){
            if(data == "success"){
                window.location.href = "admin.php";
            } else {
                $("#loginMsg").text(data);
            }
        });
    });

    // Xử lý đăng ký
    $("#registerForm").submit(function(e){
        e.preventDefault();
        let pass1 = $("#regPassword").val();
        let pass2 = $("#regPassword2").val();
        if(pass1 !== pass2){
            $("#registerMsg").text("Mật khẩu nhập lại không khớp!");
            return;
        }
        $.post("xulydangki.php", $(this).serialize(), function(data){
            $("#registerMsg").text(data);
        });
    });
</script>
</body>
</html>
