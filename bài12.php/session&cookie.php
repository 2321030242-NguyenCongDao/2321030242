<?php
    // session
    session_start(); //bắt đầu session
    $_SESSION['name'] = "user";
    echo "session name" . $_SESSION['name'];
    // cookie
    $cookieName = "user";
    $cookieValue = "CongDao";

    setcookie($cookieName, $cookieValue, time() + 86400, "/");
    if(isset($_COOKIE[$cookieName])){
        echo "cookie đã tồn tại";
    } else {
        echo "cookie chưa được thiết lập";
    }
?>