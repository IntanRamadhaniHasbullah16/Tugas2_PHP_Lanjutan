<!DOCTYPE html>
<html>
<head>
    <title>Informasi Kontak</title>
</head>
<body>
    <h2>Data Kontak</h2>

    <?php
    // Membuat array asosiatif
    $kontak = [
        "nama" => "Intan Ramadhani Hasbullah",
        "email" => "intanramadhanihasbullah@gmail.com",
        "telepon" => "0813-4044-1220"
    ];

    // Menampilkan isi array ke layar
    echo "<b>Nama:</b> " . $kontak["nama"] . "<br>";
    echo "<b>Email:</b> " . $kontak["email"] . "<br>";
    echo "<b>Nomor Telepon:</b> " . $kontak["telepon"] . "<br>";
    ?>
    
</body>
</html>
