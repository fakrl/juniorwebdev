<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Kalkulator Sederhana</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="calculator">
        <form method="post" action="index.php">
            <!-- Input untuk Angka 1 -->
            <input type="text" name="num1" placeholder="Angka 1" required>
            
            <!-- Pilihan Operator Matematika -->
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            
            <!-- Input untuk Angka 2 -->
            <input type="text" name="num2" placeholder="Angka 2" required>
            
            <!-- Tombol untuk Mengirimkan Formulir -->
            <input type="submit" name="submit" value="Hitung">
        </form>

        <?php
        // Memeriksa apakah formulir telah dikirimkan
        if (isset($_POST['submit'])) {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $operator = $_POST['operator'];

            // Melakukan perhitungan berdasarkan operator yang dipilih
            switch ($operator) {
                case '+':
                    $result = $num1 + $num2;
                    break;
                case '-':
                    $result = $num1 - $num2;
                    break;
                case '*':
                    $result = $num1 * $num2;
                    break;
                case '/':
                    $result = $num1 / $num2;
                    break;
                default:
                    $result = "Error";
                    break;
            }

            // Menampilkan hasil perhitungan
            echo "<h3>Hasil: $result</h3>";
        }
        ?>
    </div>
</body>
</html>
