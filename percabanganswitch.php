<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php 

$pemrograman_dinamis = 2;

switch($pemrograman_dinamis){
    case 1:
        echo "Senin dan Sabtu"; 
        break;
    case 2:
        echo "Rabu dan Kamis"; 
        break;
    case 3:
        echo "Kamis dan Jumat";
        break;
    default:
        echo "Tidak ada mata kuliah tersebut";
}

?>

</body>
</html>