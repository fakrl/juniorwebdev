<?php
// Memeriksa apakah metode permintaan adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['nama']; // Mengambil nilai 'nama' dari form
  $price = $_POST['harga']; // Mengambil nilai 'harga' dari form
  $quantity = $_POST['jumlah']; // Mengambil nilai 'jumlah' dari form

  $json = file_get_contents('data.json'); // Membaca file data.json
  $products = json_decode($json, true); // Mendekode JSON menjadi array asosiatif

  // Menambahkan produk baru ke array produk
  $newProduct = array(
    'nama' => $name, // Menyimpan nilai 'nama' ke dalam array
    'harga' => $price, // Menyimpan nilai 'harga' ke dalam array
    'jumlah' => $quantity // Menyimpan nilai 'jumlah' ke dalam array
  );

  $products[] = $newProduct;

  $updatedJson = json_encode($products, JSON_PRETTY_PRINT); // Mengubah array produk menjadi JSON yang diformat dengan rapi
  file_put_contents('data.json', $updatedJson); // Menyimpan JSON ke dalam file data.json

  header('Location: index.php'); // Mengarahkan pengguna kembali ke halaman utama
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Point of Sale</title>
  <meta charset="utf-8">
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Point of Sale</h1>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
      <!-- Form untuk menambahkan produk -->
      <label for="nama">Nama Produk:</label>
      <input type="text" id="nama" name="nama" required>

      <label for="harga">Harga:</label>
      <input type="number" id="harga" name="harga" min="0" required>

      <label for="jumlah">Jumlah:</label>
      <input type="number" id="jumlah" name="jumlah" min="0" required>

      <input type="submit" value="Tambah Produk">
    </form>

    <table>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
      </tr>

      <?php
        $json = file_get_contents('data.json'); // Membaca file data.json
        $products = json_decode($json, true); // Mendekode JSON menjadi array asosiatif

        // Menampilkan data produk dalam tabel
        foreach ($products as $product) {
          echo "<tr>";
          echo "<td>" . $product['nama'] . "</td>"; // Menampilkan nama produk
          echo "<td>" . $product['harga'] . "</td>"; // Menampilkan harga produk
          echo "<td>" . $product['jumlah'] . "</td>"; // Menampilkan jumlah produk
          echo "<td>" . $product['harga'] * $product['jumlah'] . "</td>"; // Menampilkan total harga produk
          echo "</tr>";
        }
      ?>
    </table>
  </div>
</body>
</html>
