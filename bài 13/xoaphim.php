<?php
    $id = (int)($_GET['id'] ?? 0);
    mysqli_query($conn, "DELETE FROM phim WHERE id = $id");
    header("location: index.php?trang=phim");
?>