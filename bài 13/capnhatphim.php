<?php
    $id = (int)($_GET['id'] ?? 0);
    if(isset($_POST['tenphim'])){
        $tenphim = $_POST['tenphim'];
        $thoiLuong = $_POST['thoiLuong'];
        $nam = $_POST['nam'];
        $gioiThieu = $_POST['gioiThieu'];
        $theLoai = $_POST['theLoai'];
        $daodien = $_POST['daodien'];
        if(!empty($tenphim) && !empty($thoiLuong) && !empty($nam)){
            $sql = "UPDATE phim SET ten_phim = '$tenphim', thoi_luong = '$thoiLuong', nam = '$nam',
                    gioi_thieu = '$gioiThieu', dao_dien_id = '$daodien' WHERE id = $id";
            if(mysqli_query($conn, $sql)){
                mysqli_query($conn, "DELETE FROM phim_the_loai WHERE phim_id = $id");
                mysqli_query($conn, "INSERT INTO phim_the_loai(phim_id, the_loai_id) VALUES ($id, '$theLoai')");
                header("location: index.php?trang=phim");
            }
            else{
                echo "cập nhật không thành công!";
            }
        }else{
            echo "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    $ketQuaPhim = mysqli_query($conn, "SELECT * FROM phim WHERE id = $id");
    $phim = mysqli_fetch_assoc($ketQuaPhim);

    $ketQuaTL = mysqli_query($conn, "SELECT the_loai_id FROM phim_the_loai WHERE phim_id = $id LIMIT 1");
    $rowTL = mysqli_fetch_assoc($ketQuaTL);
    $theLoaiHienTai = $rowTL['the_loai_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            width: 90%;
            margin: auto;
        }
    </style>
</head>
<body>
    <h1>Cập nhật phim</h1>
    <form action="index.php?trang=capnhatphim&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenphim" type="text" value="<?php echo $phim['ten_phim'] ?>">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="number" value="<?php echo $phim['thoi_luong'] ?>">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" type="number" value="<?php echo $phim['nam'] ?>">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"><?php echo $phim['gioi_thieu'] ?></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                <?php
                    $ketQuaTheLoai = mysqli_query($conn, "select * from the_loai");
                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){
                ?>
                    <option value="<?php echo $row['id'] ?>" <?php if($row['id'] == $theLoaiHienTai) echo "selected" ?>>
                        <?php echo $row['ten_the_loai'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Đạo diễn</p>
            <select name="daodien" id="">
                <?php
                    $ketQuaDaoDien = mysqli_query($conn, "select * from dao_dien");
                    while($row = mysqli_fetch_assoc($ketQuaDaoDien)){
                ?>
                    <option value="<?php echo $row['id'] ?>" <?php if($row['id'] == $phim['dao_dien_id']) echo "selected" ?>>
                        <?php echo $row['ten_dao_dien'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>