<?php
session_start();

// Sinh captcha ngẫu nhiên
$captcha_code = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
$_SESSION["captcha"] = $captcha_code;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            margin:0;
            display:flex;
            justify-content:center;
            align-items:center;
            height:50px;
            width:150px;
            font-size:26px;
            font-weight:bold;
            letter-spacing:5px;
            background:#f0f0f0;
            font-family: monospace;
            user-select:none;
        }
    </style>
</head>
<body>
    <?php echo $captcha_code; ?>
</body>
</html>
