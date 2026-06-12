<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$a = 12;
$b = 5;

// AND
$c = $a & $b;
echo $a." & ".$b." = ".$c;
echo "<br>";

// OR
$c = $a | $b;
echo $a." | ".$b." = ".$c;
echo "<br>";

// XOR
$c = $a ^ $b;
echo $a." ^ ".$b." = ".$c;
echo "<br>";

// NOT
$c = ~$a;
echo "~".$a." = ".$c;
echo "<br>";

// geser kiri
$c = $a << 1;
echo $a." << 1 = ".$c;
echo "<br>";

// geser kanan
$c = $a >> 1;
echo $a." >> 1 = ".$c;

?>
    
</body>
</html>