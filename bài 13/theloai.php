<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoitl">Thêm thể loại</a>
<h1>Danh sách thể loại</h1>
<table>
    <tr>
        <th>id</th>
        <th>Tên Thể Loại</th>
        <th>Chức năng</th>
    </tr>
    <?php
        $ketQua = mysqli_query($conn, "select * from the_loai");
        while($row = mysqli_fetch_assoc($ketQua)){
    ?>
    <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo htmlspecialchars($row['ten_the_loai']) ?></td>
        <td>
            <a href="index.php?trang=capnhattheloai&id=<?php echo $row['id'] ?>">Sửa</a>
            <a href="index.php?trang=xoatl&id=<?php echo $row['id'] ?>"
               style="color: red">Xoá</a>
            
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>