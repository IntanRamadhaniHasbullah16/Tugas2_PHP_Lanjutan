<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP dengan Fungsi</title>
    <style>
        body {
            font-family: Times, Arial, sans-serif;
        }
        h2 {
            font-size: 30px;
            font-weight: bold;
        }
        input[type=number] {
            width: 50px;
            padding: 5px;
        }
        input[type=submit] {
            margin: 3px;
            padding: 5px 8px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <h2>Kalkulator Sederhana</h2>

    <form method="POST" action="">
        Bilangan 1: <input type="number" name="bilangan1" required><br><br>
        Bilangan 2: <input type="number" name="bilangan2" required><br><br>

        <input type="submit" name="tambah" value="Penjumlahan">
        <input type="submit" name="kurang" value="Pengurangan">
        <input type="submit" name="kali" value="Perkalian">
        <input type="submit" name="bagi" value="Pembagian">
    </form>

    <h3>Hasil Perhitungan:</h3>
    <?php
    function tambah($a, $b) {
        return $a + $b;
    }

    function kurang($a, $b) {
        return $a - $b;
    }

    function kali($a, $b) {
        return $a * $b;
    }

    function bagi($a, $b) {
        if ($b == 0) {
            return "Tidak dapat dibagi oleh 0";
        } else {
            return $a / $b;
        }
    }

    if (isset($_POST['bilangan1']) && isset($_POST['bilangan2'])) {
        $bilangan1 = $_POST['bilangan1'];
        $bilangan2 = $_POST['bilangan2'];
        $hasil = "";

        if (isset($_POST['tambah'])) {
            $hasil = tambah($bilangan1, $bilangan2);
        } 
        elseif (isset($_POST['kurang'])) {
            $hasil = kurang($bilangan1, $bilangan2);
        } 
        elseif (isset($_POST['kali'])) {
            $hasil = kali($bilangan1, $bilangan2);
        } 
        elseif (isset($_POST['bagi'])) {
            $hasil = bagi($bilangan1, $bilangan2);
        }

        echo "<b>$hasil</b>";
    }
    ?>
</body>
</html>
