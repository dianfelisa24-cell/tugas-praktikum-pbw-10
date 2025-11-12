<?php
$angkaBin = date("n");
switch($angkaBin)
{
    case 1 : $namaBin = "januari";
        break;
    case 2 : $namaBin = "februari";
        break;
    case 3 : $namaBin = "maret";
        break;
    case 4 : $namaBin = "april";
        break;
    case 5 : $namaBin = "meii";
        break;
    case 6 : $namaBin = "juni";
        break;
    case 7 : $namaBin = "juli";
        break;
    case 8 : $namaBin = "agustus";
        break;
    case 9 : $namaBin = "september";
        break;
    case 10 : $namaBin = "oktober";
        break;
    case 11 : $namaBin = "november";
        break;
    case 12 : $namaBin = "desember";
        break;
}
echo "nama bulan sekarang adalah : ".$namaBin;
?>