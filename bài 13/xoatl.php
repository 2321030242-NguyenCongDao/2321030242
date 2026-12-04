<?php
    $id = (int)($_GET['id'] ?? 0);
    mysqli_query($conn, "DELETE FROM the_loai WHERE id = $id");
    header("location: index.php?trang=theloai");
?>