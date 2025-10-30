<form method="POST" action="">
    <p>Pilih Hobi Kamu:</p>
    <input name="hobby[]" type="checkbox" value="Membaca"> Membaca<br>
    <input name="hobby[]" type="checkbox" value="Olahraga"> Olahraga<br>
    <input name="hobby[]" type="checkbox" value="Fotografi"> Fotografi<br>
    <input name="hobby[]" type="checkbox" value="Travelling"> Travelling<br>
    <input name="hobby[]" type="checkbox" value="Programming"> Programming<br>
    <input name="hobby[]" type="checkbox" value="Otomotif"> Otomotif<br>
    <input name="hobby[]" type="checkbox" value="Memancing"> Memancing<br>
    <input name="hobby[]" type="checkbox" value="Bermusik"> Bermusik<br><br>
    <input type="submit" value="Proses">
</form>

<?php
if (isset($_POST['hobby'])) {
    $hobby = $_POST['hobby'];
    $jumlah_hobby = count($hobby);

    echo "<h3>Hobi yang Kamu Pilih:</h3>";
    for ($i = 0; $i < $jumlah_hobby; $i++) {
        echo $hobby[$i] . "<br>";
    }
} else {
    echo "<p>Belum ada hobi yang dipilih.</p>";
}
?>
