<style>
    table{ width: 100%; }
    th,td{ border: 1px solid black; }
</style>
<h1>Danh sách Phim</h1>
<table>
    <tr>
        <th>id</th>
        <th>Tên phim</th>
        <th>Thời lượng</th>
        <th>Năm</th>
        <th>Thể loại</th>
        <th>Diễn viên</th>
    </tr>
    <?php
        $sql = "SELECT p.id, p.ten_phim, p.thoi_luong, p.nam,
                    GROUP_CONCAT(DISTINCT tl.ten_the_loai SEPARATOR ', ') AS the_loai,
                    GROUP_CONCAT(DISTINCT dv.ten_dien_vien SEPARATOR ', ') AS dien_vien
                FROM phim p
                LEFT JOIN phim_the_loai ptl ON ptl.phim_id = p.id
                LEFT JOIN the_loai tl ON tl.id = ptl.the_loai_id
                LEFT JOIN phim_dien_vien pdv ON pdv.phim_id = p.id
                LEFT JOIN dien_vien dv ON dv.id = pdv.dien_vien_id
                GROUP BY p.id, p.ten_phim, p.thoi_luong, p.nam
                ORDER BY p.id";
        $ketQua = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($ketQua)){
    ?>
    <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo htmlspecialchars($row['ten_phim'] ?? '') ?></td>
        <td><?php echo $row['thoi_luong'] ?></td>
        <td><?php echo $row['nam'] ?></td>
        <td><?php echo htmlspecialchars($row['the_loai'] ?? 'Chưa có') ?></td>
        <td><?php echo htmlspecialchars($row['dien_vien'] ?? 'Chưa có') ?></td>
    </tr>
    <?php } ?>
</table>