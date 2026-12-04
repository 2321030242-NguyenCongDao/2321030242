<?php
    if(isset($_POST['tenTheLoai'])){
        $ten = trim($_POST['tenTheLoai']);
        if($ten != ''){
            $stmt = mysqli_prepare($conn, "INSERT INTO the_loai (ten_the_loai) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $ten);
            if(mysqli_stmt_execute($stmt)){
                header("location: index.php?trang=theloai");
            }
            echo "Thêm không thành công!";
        }else{
            echo "Vui lòng nhập tên thể loại!";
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
    <h1>Thêm thể loại</h1>
<form action="index.php?trang=themmoitl" method="POST">
    <p>Tên thể loại</p>
    <input name="tenTheLoai" type="text" required>
    <button>Thêm</button>
</form>
</body>
</html>
