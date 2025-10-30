<?php
$teks = "Ini adalah contoh string.";

$panjang = strlen($teks);

$teks_besar = strtoupper($teks);

$potongan = substr($teks_besar, 8, 12);

echo "String input: $teks<br>";
echo "Panjang string: $panjang<br>";
echo "String menjadi huruf besar: $teks_besar<br>";
echo "Potongan string: $potongan<br>";
?>