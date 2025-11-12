<?php
$jam_kerja = $_POST['jam_kerja'];
$upah_per_jam = 2000;
$upah_lembur_per_jam = 3000;

if ($jam_kerja > 48) {
    $jam_normal = 48;
    $jam_lembur = $jam_kerja - 48;
    $total_upah = ($jam_normal * $upah_per_jam) + ($jam_lembur * $upah_lembur_per_jam);
} else {
    $total_upah = $jam_kerja * $upah_per_jam;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Hitung Upah</title>
</head>
<body>
    <h1>Hasil Hitung Upah</h1>
    <p>Jumlah Jam Kerja: <?php echo $jam_kerja; ?> jam</p>
    <p>Total Upah: Rp. <?php echo number_format($total_upah, 0, ',', '.'); ?></p>
    <a href="upah.html">Kembali</a>
</body>
</html>