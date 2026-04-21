    <?php
    // Menerima nilai dari form
    $nama = $_POST['nama'];
    $matematika = $_POST['matematika'];
    $inggris = $_POST['inggris'];
    $indonesia = $_POST['indonesia'];

    // Menghitung rata-rata
    $rata_rata = ($matematika + $inggris + $indonesia) / 3;

    // Menentukan grade
    if ($rata_rata > 90) {
        $grade = 'A';
    } elseif ($rata_rata >= 80 && $rata_rata <= 89) {
        $grade = 'B';
    } else {
        $grade = 'C';
    }

    // Menampilkan hasil
    echo "<br>Nama: $nama<br>";
    echo "<br>Nilai Rata-rata: $rata_rata<br>";
    echo "<br>Grade: $grade<br>";
    ?>
</body>
</html>
