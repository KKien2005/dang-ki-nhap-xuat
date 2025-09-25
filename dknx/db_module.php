<?php
function taoKetNoi(&$link) {
    $link = mysqli_connect("localhost", "root", "", "user_db");
    if (!$link) {
        die("Không thể kết nối MySQL: " . mysqli_connect_error());
    }
    mysqli_set_charset($link, "utf8");
}

function giaiPhongBoNho($link, $result = null) {
    if ($result instanceof mysqli_result) {
        mysqli_free_result($result); // chỉ free nếu SELECT có trả về
    }
    if ($link) {
        mysqli_close($link);
    }
}


function chayTruyVanTraVeDL($link, $query) {
    $result = mysqli_query($link, $query);
    return $result;
}

function chayTruyVanKhongTraVeDL($link, $query) {
    mysqli_query($link, $query);
}
?>
