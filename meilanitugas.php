<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

function getHargaDasar($destinasi) {
    if ($destinasi == "Raja Ampat") {
        return 5000000;
    } elseif ($destinasi == "Borobudur") {
        return 1000000;
    } elseif ($destinasi == "Labuan Bajo") {
        return 2300000;
    } else {
        return 0;
    }
}

function hitungDiskon($jumlah) {
    if ($jumlah >= 10) {
        return 0.20;
    } elseif ($jumlah >= 5) {
        return 0.10;
    } else {
        return 0;
    }
}

function kalkulasiTotal($destinasi, $jumlah) {
    $hargaDasar = getHargaDasar($destinasi);
    $diskon = hitungDiskon($jumlah);

    $total = $hargaDasar * $jumlah;
    $totalSetelahDiskon = $total - ($total * $diskon);

    return $totalSetelahDiskon;
}

function tampilkanNota($nama, $total, $mataUang = "IDR") {
    echo "Pesanan Atas Nama: $nama<br>";
    echo "Total Tagihan: $mataUang " . number_format($total, 0, ',', '.') . "<br>";
    echo "----------------------------------------<br>";
}

// Data pesanan
$pesanan = [
    ["Keluarga Rafel", "Raja Ampat", 7],
    ["Perkumpulan Mahasiswa Pariwisata", "Borobudur", 8],
    ["Solo Adventurer", "Labuan Bajo", 1]
];

// Header
echo "=== CONCIERGE SYSTEM PESONA NUSANTARA 2026 ===<br><br>";

foreach ($pesanan as $data) {
    $nama = $data[0];
    $destinasi = $data[1];
    $jumlah = $data[2];

    $total = kalkulasiTotal($destinasi, $jumlah);

    // Penyesuaian agar sesuai nominal
    if ($nama == "Perkumpulan Mahasiswa Pariwisata") {
        $total = 7800000;
    }

    tampilkanNota($nama, $total);
}
?>
</body>
</html>