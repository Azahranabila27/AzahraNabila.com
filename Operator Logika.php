<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$umur = 18;
$punyaKTP = true;

// Operator AND (&&)
if ($umur >= 17 && $punyaKTP) {
    echo "Boleh membuat SIM";
} else {
    echo "Belum memenuhi syarat";
}

echo "<br>";

// Operator OR (||)
$punyaUang = false;
$punyaVoucher = true;

if ($punyaUang || $punyaVoucher) {
    echo "Bisa beli makanan";
} else {
    echo "Tidak bisa beli";
}

echo "<br>";

// Operator NOT (!)
$hujan = false;

if (!$hujan) {
    echo "Bisa pergi keluar";
} else {
    echo "Tetap di rumah";
}

?>
</body>
</html>