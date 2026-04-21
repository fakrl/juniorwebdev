<!DOCTYPE html>
<html>
<head>
  <title>Data Customer</title>
  <style>
    .output-table {
      border: 1px solid #ddd;
      border-collapse: collapse;
      width: 50%;
    }

    .output-table th, .output-table td {
      padding: 8px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .output-table.small {
      font-size: 12px;
    }
  </style>
</head>
<body>
  <h2>Data Customer</h2>
  <form method="post">
    <label for="name">Nama:</label>
    <input type="text" id="name" name="name" required>
    <br><br>
    <label for="gender">Jenis Kelamin:</label>
    <input type="radio" id="Laki-laki" name="gender" value="Laki-laki" required>
    <label for="Laki-laki">Laki-laki</label>
    <input type="radio" id="Perempuan" name="gender" value="Perempuan">
    <label for="Perempuan">Perempuan</label>
    <br><br>
    <input type="submit" name="submit" value="Submit">
  </form>

<?php
if(isset($_POST['submit'])){
  // Mendapatkan data dari input form
  $name = $_POST['name'];
  $gender = $_POST['gender'];

  // Mendapatkan data JSON customer dari file
  $json_data = file_get_contents("data.json");

  // Mengubah data JSON menjadi array
  $customers = json_decode($json_data, true);

  // Menambahkan data baru ke dalam array customers
  $customers[] = array("name" => $name, "gender" => $gender);

  // Mengubah kembali array menjadi JSON dengan format yang lebih rapih
  $updated_json_data = json_encode($customers, JSON_PRETTY_PRINT);

  // Menyimpan data JSON ke dalam file
  file_put_contents("data.json", $updated_json_data);

  // Menampilkan hasil data customer dalam tabel
  echo "<h3>Data Customer:</h3>";
  echo "<table class='output-table'>";
  echo "<tr><th>Nama</th><th>Jenis Kelamin</th></tr>";

  foreach ($customers as $customer) {
    echo "<tr><td>".$customer['name']."</td><td>".$customer['gender']."</td></tr>";
  }

  echo "</table>";
}
?>
</body>
</html>
