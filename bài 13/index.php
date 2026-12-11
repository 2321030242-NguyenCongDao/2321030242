<?php
    ob_start(); // để header() trong các file include vẫn chạy
    session_start();
    include('connect.php');

    if (!isset($_SESSION['dangnhapthanhcong']) || $_SESSION['dangnhapthanhcong'] != "sucses") {
        header('location: login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
        }
        nav{
            background-color: pink;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?trang=taikhoan">Tài khoản</a></li>
            <li><a href="index.php?trang=phim">Phim</a></li>
            <li><a href="index.php?trang=theloai">Thể loại</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "taikhoan":
                    include("taikhoan.php");
                    break;
                case "phim":
                    include("phim.php");
                    break;
                case "theloai":
                    include("theloai.php");
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: login.php');
                    break;
                case "themmoitk":
                    include("themmoitk.php");
                    break;
                case "xoatk":
                    include("xoatk.php");
                    break;
                case "suatk":
                    include("suatk.php");
                    break;
                case "themmoitl":
                    include("themmoitl.php");
                    break;
                case "capnhattheloai":
                    include("capnhattl.php");
                    break;
                case "xoatl":
                    include("xoatl.php");
                    break;
                case "themmoiphim":
                    include("themmoiphim.php");
                    break;
                case "xoaphim":
                    include("xoaphim.php");
                    break;
                case "capnhatphim":
                    include("capnhatphim.php");
                    break;
            } 
        }
    ?>
</body>
</html>