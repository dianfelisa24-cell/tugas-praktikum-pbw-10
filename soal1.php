<?php
$tahun = $_POST['tahun'];

if (($tahun % 4 == 0 && $tahun % 100 != 0) || $tahun % 400 == 0) {
    $kabisat = "Tahun Kabisat";
} else {
    $kabisat = "Bukan Tahun Kabisat";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Cek Tahun Kabisat</title>
</head>
<body>
    <h1>Hasil Cek Tahun Kabisat</h1>
    <p>Tahun <?php echo $tahun; ?> adalah <?php echo $kabisat; ?></p>
    <a href="tahun.html">Kembali</a>
</body>
</html>