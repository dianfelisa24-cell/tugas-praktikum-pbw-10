<?php
// Mendapatkan bulan saat ini dalam format angka (1-12)
$bulan = date('n');

switch ($bulan) {
    case 1:
        $nama_bulan = "Januari";
        $jumlah_hari = 31;
        break;
    case 2:
        $nama_bulan = "Februari";
        // Perlu pengecekan tahun kabisat untuk menentukan jumlah hari yang tepat
        $tahun = date('Y');
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || $tahun % 400 == 0) {
            $jumlah_hari = 29; // Tahun kabisat
        } else {
            $jumlah_hari = 28;
        }
        break;
    case 3:
        $nama_bulan = "Maret";
        $jumlah_hari = 31;
        break;
    case 4:
        $nama_bulan = "April";
        $jumlah_hari = 30;
        break;
    case 5:
        $nama_bulan = "Mei";
        $jumlah_hari = 31;
        break;
    case 6:
        $nama_bulan = "Juni";
        $jumlah_hari = 30;
        break;
    case 7:
        $nama_bulan = "Juli";
        $jumlah_hari = 31;
        break;
    case 8:
        $nama_bulan = "Agustus";
        $jumlah_hari = 31;
        break;
    case 9:
        $nama_bulan = "September";
        $jumlah_hari = 30;
        break;
    case 10:
        $nama_bulan = "Oktober";
        $jumlah_hari = 31;
        break;
    case 11:
        $nama_bulan = "November";
        $jumlah_hari = 30;
        break;
    case 12:
        $nama_bulan = "Desember";
        $jumlah_hari = 31;
        break;
    default:
        $nama_bulan = "Bulan tidak valid";
        $jumlah_hari = 0;
}

echo "Bulan saat ini adalah $nama_bulan dengan jumlah hari $jumlah_hari.";
?>