<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pecahan Uang</title>
</head>
<body>
    <h2>Hasil Pecahan Uang</h2>
    <?php
    $jumlahuang = $_POST['jumlahuang'];

    $a = intval($jumlahuang / 100000);
    $jumlahuang %= 100000;
    $b = intval($jumlahuang / 50000);
    $jumlahuang %= 50000;
    $c = intval($jumlahuang / 20000);
    $jumlahuang %= 20000;
    $d = intval($jumlahuang / 5000);
    $jumlahuang %= 5000;
    $e = intval($jumlahuang / 100);
    $jumlahuang %= 100;
    $f = intval($jumlahuang / 50);

    echo "Jumlah Rp 100.000 = $a lembar<br>";
    echo "Jumlah Rp 50.000 = $b lembar<br>";
    echo "Jumlah Rp 20.000 = $c lembar<br>";
    echo "Jumlah Rp 5.000 = $d lembar<br>";
    echo "Jumlah Rp 100 = $e keping<br>";
    echo "Jumlah Rp 50 = $f keping<br>";
    ?>
</body>
</html>
