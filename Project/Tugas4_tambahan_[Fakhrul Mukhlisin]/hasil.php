<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perhitungan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 20px;
        }

        h1 {
            text-align: center;
        }

        .result {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 300px;
            margin: 0 auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <h1>Hasil Perhitungan</h1>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $bilangan1 = $_POST['bilangan1'];
        $bilangan2 = $_POST['bilangan2'];

        $tambah = $bilangan1 + $bilangan2;
        $kurang = $bilangan1 - $bilangan2;
        $bagi = $bilangan1 / $bilangan2;
        $kali = $bilangan1 * $bilangan2;
    ?>
    
    <div class="result">
        <p>Bilangan pertama: <?php echo $bilangan1; ?></p>
        <p>Bilangan kedua: <?php echo $bilangan2; ?></p>
        <hr>
        <p>Hasil penjumlahan: <?php echo $tambah; ?></p>
        <p>Hasil pengurangan: <?php echo $kurang; ?></p>
        <p>Hasil pembagian: <?php echo $bagi; ?></p>
        <p>Hasil perkalian: <?php echo $kali; ?></p>
    </div>
    <?php } ?>
</body>
</html>
