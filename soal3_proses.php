<!DOCTYPE html>
<html>
<head>
  <title>Hasil Pendaftaran Mahasiswa Baru</title>
</head>
<body>
  <h1>Hasil Pendaftaran</h1>
  <?php
  $nama = $_POST['nama'];
  $tempat = $_POST['tempat_lahir'];
  $tgl = $_POST['tgl'];
  $bln = $_POST['bln'];
  $thn = $_POST['thn'];
  $alamat = $_POST['alamat'];
  $jk = $_POST['jk'];
  $asal = $_POST['asal'];
  $nilai = $_POST['nilai'];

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
