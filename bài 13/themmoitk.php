<?php
    $id = $_GET['id'];
    $sqltaikhoan = "select * from nguoi_dung where id = $id";
    echo $sqlTaiKhoan;
    $ketQua = mysqli_query($conn, $sqlTaiKhoan);
    $taiKhoan = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tendangnhap']) && 
        isset($_POST['matkhau']) &&
        isset($_POST['email']) &&
        isset($_POST['soDienThoai'])){
            $tenDangNhap = $_POST['tenDangNhap'];
            $matKhau = $_POST['matKhau'];
            $email = $_POST['email'];
            $soDienThoai = $_POST['soDienThoai'];
            if(!empty($tenDangNhap) &&
            !empty($matKhau) &&
            !empty($email) &&
            !empty($soDienThoai)){
                $sql = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `email`, `so_dien_thoai`) VALUES ('$tenDangNhap','$matKhau','$email','$soDienThoai')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=taikhoan");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm mới tài khoản</h1>
    <form action="index.php?trang=themmoitk" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tendangnhap" type="text">
        </div>
        <div>
            <p>Mật khẩu</p>
            <input name="matkhau" type="password">
        </div>
        <div>
            <p>Email</p>
            <input name="email" type="email">
        </div>
        <div>
            <p>Số điện thoại</p>
            <input name="sodienthoai" type="tel">
        </div>
        <div>
           <button>Thêm</button>
        </div>
</body>
</html>