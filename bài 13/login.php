<?php
include('connect.php');
    if(isset($_POST['tendangnhap']) && isset($_POST['matkhau'])){
        $tenDangNhap = $_POST['tendangnhap'];
        $matKhau = $_POST['matkhau'];

        $sql = "SELECT * FROM `nguoi_dung` WHERE `ten_dang_nhap` = '$tenDangNhap'  and `mat_khau`= '$matKhau'";
        $ketQua = mysqli_query($conn, $sql);
        if(mysqli_num_rows($ketQua) > 0){
            // echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangnhapthanhcong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
    <form action="login.php" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tendangnhap" type="text">
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matkhau" type="password">
        </div>
        <div>
            <button>Đăng nhập</button>
        </div>
    </form>

</body>
</html>