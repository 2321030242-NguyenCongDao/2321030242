<?php
    // session
    session_start(); //bắt đầu session
    $_SESSION['name'] = "user";
    echo "session name " . $_SESSION['name'] . "<br>";
    // cookie
    $cookieName = "user" . "<br>";
    $cookieValue = "CongDao";

    setcookie($cookieName, $cookieValue, time() + 86400, "/");
    if(isset($_COOKIE[$cookieName])){
        echo "cookie đã tồn tại" . "<br>";
    } else {
        echo "cookie chưa được thiết lập" . "<br>";
    }
?>