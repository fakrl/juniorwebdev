<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>

<h1>Kalkulator Sederhana</h1>

<form method="post">
    <input type="text" name="angka1" placeholder="Angka pertama">
    <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <input type="text" name="angka2" placeholder="Angka kedua">
    <input type="submit" value="Hitung">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST["angka1"];
    $angka2 = $_POST["angka2"];
    $operator = $_POST["operator"];

    if (is_numeric($angka1) && is_numeric($angka2)) {
        switch ($operator) {
            case "+":
                $hasil = $angka1 + $angka2;
                break;
            case "-":
                $hasil = $angka1 - $angka2;
                break;
            case "*":
                $hasil = $angka1 * $angka2;
                break;
            case "/":
                if ($angka2 != 0) {
                    $hasil = $angka1 / $angka2;
                } else {
                    echo "Tidak dapat membagi dengan nol.";
                    break;
                }
                break;
            default:
                echo "Operator tidak valid.";
                break;
        }

        echo "Hasil: " . $angka1 . " " . $operator . " " . $angka2 . " = " . $hasil;
    } else {
        echo "Masukkan angka yang valid.";
    }
}
?>

</body>
</html>
