<?php
    if(isset($_POST['tendangnhap']) && 
        isset($_POST['matkhau']) &&
        isset($_POST['email']) &&
        isset($_POST['sodienthoai'])){
            $tendangnhap = $_POST['tendangnhap'];
            $matkhau = $_POST['matkhau'];
            $email = $_POST['email'];
            $sodienthoai = $_POST['sodienthoai'];
            if(!empty($tendangnhap) &&
            !empty($matkhau) &&
            !empty($email) &&
            !empty($sodienthoai)){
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