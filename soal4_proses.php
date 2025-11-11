<!DOCTYPE html>
<html>
<head>
  <title>Hasil Pendaftaran Mahasiswa Baru (GET)</title>
</head>
<body>
  <h1>Hasil Pendaftaran Mahasiswa (GET)</h1>
  <?php
  $nama = $_GET['nama'];
  $tempat = $_GET['tempat_lahir'];
  $tgl = $_GET['tgl'];
  $bln = $_GET['bln'];
  $thn = $_GET['thn'];
  $alamat = $_GET['alamat'];
  $jk = $_GET['jk'];
  $asal = $_GET['asal'];
  $nilai = $_GET['nilai'];

  echo "<p>Terima kasih <b>$nama</b> sudah mengisi form pendaftaran.</p>";
  echo "<p>Nama Lengkap : $nama</p>";
  echo "<p>Tempat Lahir : $tempat</p>";
  echo "<p>Tanggal Lahir : $tgl-$bln-$thn</p>";
  echo "<p>Alamat Rumah : $alamat</p>";
  echo "<p>Jenis Kelamin : $jk</p>";
  echo "<p>Asal Sekolah : $asal</p>";
  echo "<p>Nilai UAN : $nilai</p>";
  ?>
</body>
</html>
