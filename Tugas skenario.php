<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$saldo_user = 50000;
$golongan_kendaraan = 1;

if ($saldo_user >= 20000) {

    if ($golongan_kendaraan == 1) {
        $tarif = 20000;
        $jenis = "Sedan/Jip";
    } elseif ($golongan_kendaraan == 2) {
        $tarif = 35000;
        $jenis = "Truk Kecil";
    } else {
        echo "Golongan tidak terdaftar";
    }

    // cek saldo lagi
    if ($golongan_kendaraan == 1 || $golongan_kendaraan == 2) {
        if ($saldo_user >= $tarif) {
            $saldo_user = $saldo_user - $tarif;

            echo "Jenis kendaraan: $jenis <br>";
            echo "Tarif: Rp $tarif <br>";
            echo "Sisa saldo: Rp $saldo_user";
        } else {
            echo "Saldo tidak cukup";
        }
    }

} else {
    echo "Saldo kurang dari 20000";
}
?>
</body>
</html>