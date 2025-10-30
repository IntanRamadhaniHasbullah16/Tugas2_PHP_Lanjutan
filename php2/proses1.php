<!DOCTYPE html>
<html>
<head>
    <title>Hasil Penghitungan Karakter</title>
</head>
<body>
    <h2>Hasil Penghitungan</h2>

    <?php
    if (isset($_POST['teks'])) {
        $teks = $_POST['teks'];             
        $jumlah_karakter = strlen($teks); 

        echo "Teks yang kamu masukkan: <b>$teks</b><br>";
        echo "Jumlah karakter dalam teks tersebut adalah: <b>$jumlah_karakter</b>.";
    } else {
        echo "Tidak ada data yang dikirim.";
    }
    ?>
</body>
</html>
