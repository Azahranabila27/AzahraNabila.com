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
$b = 6;

// lebih besar
$c = $a > $b;
echo $a . " > " . $b . " = " . $c;
echo "<br>";

// lebih kecil
$c = $a < $b;
echo $a . " < " . $b . " = " . $c;
echo "<br>";

// sama dengan
$c = $a == $b;
echo $a . " == " . $b . " = " . $c;
echo "<br>";

// tidak sama dengan
$c = $a != $b;
echo $a . " != " . $b . " = " . $c;
echo "<br>";

// lebih besar sama dengan
$c = $a >= $b;
echo $a . " >= " . $b . " = " . $c;
echo "<br>";

// lebih kecil sama dengan
$c = $a <= $b;
echo $a . " <= " . $b . " = " . $c;
echo "<br>";

?>
</body>
</html>