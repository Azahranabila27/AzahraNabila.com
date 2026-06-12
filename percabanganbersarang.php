<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$umur = 19;
$punyaTiket = true;

if ($umur >= 17) {
    
    if ($punyaTiket) {
        echo "Silakan masuk bioskop";
    } else {
        echo "Harus beli tiket dulu";
    }

} else {
    echo "Umur belum cukup untuk masuk";
}

?>
</body>
</html>