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
    <h1>Danh sách Phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên Phim</th>
            <th>Thời lượng</th>
            <th>Năm</th>
        </tr>
        <?php
            
            $sql = "select * from phim";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['thoi_luong'] ?></td>
            <td><?php echo $row['nam'] ?></td>
        </tr>
        <?php 
             }
        ?>
    </table>
</body>
</html>