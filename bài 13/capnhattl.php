<?php
    $id = (int)($_GET['id'] ?? 0);

    if(isset($_POST['tenTheLoai'])){
        $ten = trim($_POST['tenTheLoai']);
        if($ten != ''){
            $stmt = mysqli_prepare($conn, "UPDATE the_loai SET ten_the_loai = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $ten, $id);
            if(mysqli_stmt_execute($stmt)){
                header("location: index.php?trang=theloai");
                exit;
            }
            echo "Cập nhật không thành công!";
        }else{
            echo "Vui lòng nhập tên thể loại!";
        }
    }

    $ketQua = mysqli_query($conn, "SELECT * FROM the_loai WHERE id = $id");
    $theLoai = mysqli_fetch_assoc($ketQua);
    if(!$theLoai){
        echo "Không tìm thấy thể loại!";
        return;
    }
?>
<h1>Cập nhật thể loại</h1>
<form action="index.php?trang=capnhattheloai&id=<?php echo $id ?>" method="POST">
    <p>Tên thể loại</p>
    <input name="tenTheLoai" type="text" required
           value="<?php echo htmlspecialchars($theLoai['ten_the_loai']) ?>">
    <button>Cập nhật</button>
</form>