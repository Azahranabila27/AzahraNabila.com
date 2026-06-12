<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$daftarHarga = [
    "Raja Ampat" => 5000000,
    "Borobudur"  => 1000000
];

$pesanan = [
    ["nama" => "Keluarga Smith", "destinasi" => "Raja Ampat", "jumlah" => 4],
    ["nama" => "Rombongan Sekolah", "destinasi" => "Borobudur", "jumlah" => 12],
    ["nama" => "Solo Traveler", "destinasi" => "Borobudur", "jumlah" => 1],
];

function getHargaDasar($destinasi, $daftarHarga) {
    return $daftarHarga[$destinasi] ?? 0;
}

function hitungDiskon($jumlah) {
    if ($jumlah >= 10) return 0.2;
    if ($jumlah >= 5) return 0.1;
    return 0;
}

function kalkulasiTotal($destinasi, $jumlah, $daftarHarga) {
    $harga = getHargaDasar($destinasi, $daftarHarga);
    $total = $harga * $jumlah;
    $diskon = hitungDiskon($jumlah);

    return $total * (1 - $diskon);
}

function tampilkanNota($nama, $destinasi, $jumlah, $total) {
    echo "<div style='
        width: 380px;
        margin: 15px auto;
        padding: 15px;
        border-radius: 10px;
        background: #f3b5b5;
        box-shadow: 0 2px 6px rgba(255, 123, 123, 0.1);
        font-family: Arial;
    '>";

    echo "<b>Pesona Nusantara 2026</b><br>";
    echo "<hr>";

    echo "Nama        : $nama <br>";
    echo "Destinasi   : $destinasi <br>";
    echo "Jumlah      : $jumlah orang <br>";

    echo "<hr>";

    echo "<b>Total Bayar</b><br>";
    echo "Rp " . number_format($total, 0, ',', '.') . "<br>";

    echo "</div>";
}

// ===== OUTPUT =====
echo "<h2 style='text-align:center;'>CONCIERGE SYSTEM</h2>";

foreach ($pesanan as $p) {
    $total = kalkulasiTotal($p["destinasi"], $p["jumlah"], $daftarHarga);
    tampilkanNota($p["nama"], $p["destinasi"], $p["jumlah"], $total);
}
?>
</body>
</html>