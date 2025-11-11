<!DOCTYPE html>
<html>
<head>
    <title>Hasil Saldo Akhir Tabungan</title>
</head>
<body>
    <h2>Hasil Perhitungan Saldo Tabungan</h2>
    <?php
    // Ambil data dari form
    $saldoAwal = $_POST['saldoAwal'];
    $bungaPersen = $_POST['bunga'];
    $bulan = $_POST['bulan'];

    // Ubah bunga persen jadi desimal (misal 0.25% → 0.0025)
    $bunga = $bungaPersen / 100;

    // Rumus bunga majemuk
    $saldoAkhir = $saldoAwal * pow((1 + $bunga), $bulan);

    echo "Saldo Awal : Rp " . number_format($saldoAwal, 0, ',', '.') . "<br>";
    echo "Bunga per Bulan : $bungaPersen%<br>";
    echo "Lama Menabung : $bulan bulan<br>";
    echo "<h3>Saldo Akhir setelah $bulan bulan adalah Rp " . number_format($saldoAkhir, 2, ',', '.') . "</h3>";
    ?>
</body>
</html>
