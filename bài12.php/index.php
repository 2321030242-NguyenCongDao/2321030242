<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        //code php viết ở đây
        // in ra màn hình dùng echo
        echo "Hello World! <br>";
        // biến $
        $hoten = " Công Đạo";
        $tuoi = 21;

        echo $hoten;
        // nối chuỗi .
        echo $hoten . " " . $tuoi . " tuổi <br>";
        $sothunhat = 10;
        $sothuhai = 5;
        // + - * % toán tử
        $ketqua = $sothunhat + $sothuhai;
        echo $ketqua . "<br>";
        // += -= /= *= %=
        $sothunhat%=$sothuhai;
        echo $sothunhat . "<br>";

        $diem = 7;
        if($diem < 4){
            echo "F";
        }
        elseif($diem >= 4 && $diem < 5){
            echo "D";
        }
        elseif($diem >= 5 && $diem < 7){
            echo "C";
        }
        elseif($diem >= 7 && $diem < 8){
            echo "B";
        }
        else{
            echo "A";
        }
        // switch case
        $color = "red";
        switch($color){
            case "red":
                echo "<br>";
                echo "IS RED";
                break;
            case "blue":
                echo "<br>";
                echo "IS BLUE";
                break;
            default:
                echo "<br>";
                echo "NO COLOR";
                break;
        }
        echo "<br>";
        for ($i = 0; $i < 10 ; $i++){
            echo $i . "<br>";
        }
    ?>
</body>
</html>