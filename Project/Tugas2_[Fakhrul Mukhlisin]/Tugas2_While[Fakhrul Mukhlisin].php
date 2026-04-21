<html>
<head>
	<title>font judul</title>
</head>
<body>
	<h2>cetak bilangan ganjil genap 1-100</h2>
<?php


 $i = 1;
while ($i <= 100) {
    if ($i % 2 == 0) {
        echo $i . " adalah angka genap<br>";
    } else {
        echo $i . " adalah angka ganjil<br>";
    }
    $i++;
}


 ?>

