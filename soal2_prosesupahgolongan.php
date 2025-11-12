<?php
$jam_kerja = $_POST['jam_kerja'];
$golongan = $_POST['golongan'];
$upah_lembur_per_jam = 3000;

// Menentukan upah per jam berdasarkan golongan
switch ($golongan) {
    case 'A':
        $upah_per_jam = 4000;
        break;
    case 'B':
        $upah_per_jam = 5000;
        break;
    case 'C':
        $upah_per_jam = 6000;
        break;
    case 'D':
        $upah_per_jam = 7500;
        break;
    default:
        $upah_per_jam = 0; // Jika golongan tidak valid
}

// Menghitung upah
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
    <p>Golongan Karyawan: <?php echo $golongan; ?></p>
    <p>Jumlah Jam Kerja: <?php echo $jam_kerja; ?> jam</p>
    <p>Total Upah: Rp. <?php echo number_format($total_upah, 0, ',', '.'); ?></p>
    <a href="upah_golongan.html">Kembali</a>
</body>
</html>