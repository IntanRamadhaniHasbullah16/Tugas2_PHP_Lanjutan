<?php
$tanggal_waktu = date("Y m d H:i:s");
$hari = date("l");
$hari_indonesia = [
    "Sunday" => "Minggu",
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu"
];
$hari_terjemahan = $hari_indonesia[$hari];

$tanggal = date ("d  F Y");

echo "Tanggal dan waktu saat ini: $tanggal_waktu<br>";
echo "Hari ini adalah: $hari_terjemahan<br>";
echo "Tanggal hari ini dalam format Indonesia: $tanggal<br>";
?>