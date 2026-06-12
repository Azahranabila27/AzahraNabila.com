<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

$suhu = 28;

if ($suhu > 35) {
    $keterangan = "Panas banget";
} elseif ($suhu > 25) {
    $keterangan = "Hangat";
} elseif ($suhu > 15) {
    $keterangan = "Sejuk";
} else {
    $keterangan = "Dingin";
}

echo "Suhu: $suhu derajat<br>";
echo "Keterangan: $keterangan";

?>

</body>
</html>