<?php
    $id = (int)($_GET['id'] ?? 0);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $ten = $_POST['tendangnhap'] ?? '';
        $mk = $_POST['matkhau'] ?? '';
        $email = $_POST['email'] ?? '';
        $sdt = $_POST['sodienthoai'] ?? '';

        if ($ten != '' && $email != '' && $sdt != '') {
            if ($mk != '') {
                $stmt = mysqli_prepare($conn, "UPDATE nguoi_dung SET ten_dang_nhap=?, email=?, so_dien_thoai=?, mat_khau=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "ssssi", $ten, $email, $sdt, $mk, $id);
            } else { // để trống mật khẩu thì giữ mật khẩu cũ
                $stmt = mysqli_prepare($conn, "UPDATE nguoi_dung SET ten_dang_nhap=?, email=?, so_dien_thoai=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssi", $ten, $email, $sdt, $id);
            }

            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php?trang=taikhoan");
                exit;
            }
            echo "Sửa không thành công!";
        } else {
            echo "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    $stmt = mysqli_prepare($conn, "SELECT * FROM nguoi_dung WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $taiKhoan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$taiKhoan) {
        echo "Không tìm thấy tài khoản!";
        return;
    }
?>
<h1>Sửa tài khoản</h1>
<form action="index.php?trang=suatk&id=<?php echo $id ?>" method="POST">
    <p>Tên đăng nhập</p>
    <input name="tendangnhap" type="text" value="<?php echo htmlspecialchars($taiKhoan['ten_dang_nhap']) ?>">
    <p>Mật khẩu mới (để trống nếu không đổi)</p>
    <input name="matkhau" type="password">
    <p>Email</p>
    <input name="email" type="email" value="<?php echo htmlspecialchars($taiKhoan['email']) ?>">
    <p>Số điện thoại</p>
    <input name="sodienthoai" type="tel" value="<?php echo htmlspecialchars($taiKhoan['so_dien_thoai']) ?>">
    <p><button>Lưu</button></p>
</form>