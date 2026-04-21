<!DOCTYPE html>
<html>
<head>
  <title>Pendaftaran Rute Penerbangan</title>

  <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
  <h2>Pendaftaran Rute Penerbangan</h2>
  
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mendapatkan nilai-nilai yang dikirim melalui $_POST
    $maskapai = $_POST['maskapai'];
    $bandara_asal = $_POST['bandara_asal'];
    $bandara_tujuan = $_POST['bandara_tujuan'];
    $harga_tiket = $_POST['harga_tiket'];

    // Menyimpan pemesanan ke dalam array
    $pemesanan = array(
      'maskapai' => $maskapai,
      'bandara_asal' => $bandara_asal,
      'bandara_tujuan' => $bandara_tujuan,
      'harga_tiket' => $harga_tiket
    );

    // Membaca data tiket yang sudah ada dari file JSON
    $data_tiket = file_get_contents('tiket.json');
    $tiket = json_decode($data_tiket, true);

    // Menambahkan pemesanan ke dalam array tiket
    $tiket['pemesanan'][] = $pemesanan;

    // Menyimpan data tiket ke dalam file JSON
    file_put_contents('tiket.json', json_encode($tiket, JSON_PRETTY_PRINT));
  }
  ?>

  <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
    <table>
      <tr>
        <td><label for="maskapai">Maskapai:</label></td>
        <td>
          <select name="maskapai" id="maskapai">
            <option value="">Pilih Maskapai</option>
            <option value="Air Asia">Air Asia</option>
            <option value="Garuda Indonesia">Garuda Indonesia</option>
            <option value="Lion Air">Lion Air</option>
            <option value="Citilink">Citilink</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><label for="bandara_asal">Bandara Asal:</label></td>
        <td>
          <select name="bandara_asal" id="bandara_asal">
            <option value="">Pilih Bandara Asal</option>
            <option value="CGK">Soekarno-Hatta International Airport</option>
            <option value="BDO">Husein Sastranegara International Airport</option>
            <option value="MLG">Abdul Rachman Saleh Airport</option>
            <option value="SUB">Juanda International Airport</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><label for="bandara_tujuan">Bandara Tujuan:</label></td>
        <td>
          <select name="bandara_tujuan" id="bandara_tujuan">
            <option value="">Pilih Bandara Tujuan</option>
            <option value="DPS">Ngurah Rai International Airport</option>
            <option value="UPG">Hasanuddin International Airport</option>
            <option value="INX">Sultan Iskandarmuda International Airport</option>
            <option value="BTJ">Sultan Iskandar Muda International Airport</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><label for="harga_tiket">Harga Tiket:</label></td>
        <td><input type="text" name="harga_tiket" id="harga_tiket"></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;"><input type="submit" value="Submit"></td>
      </tr>
    </table>
  </form>

  <h2>Daftar Rute Tersedia</h2>

  <?php
  // Menampilkan data pemesanan tiket yang sudah ada dalam bentuk tabel
  $data_tiket = file_get_contents('tiket.json');
  $tiket = json_decode($data_tiket, true);

  // Membuat array untuk memetakan singkatan bandara ke nama lengkapnya
  $bandara = array(
    'CGK' => 'Soekarno-Hatta International Airport',
    'BDO' => 'Husein Sastranegara International Airport',
    'MLG' => 'Abdul Rachman Saleh Airport',
    'SUB' => 'Juanda International Airport',
    'DPS' => 'Ngurah Rai International Airport',
    'UPG' => 'Hasanuddin International Airport',
    'INX' => 'Sultan Iskandarmuda International Airport',
    'BTJ' => 'Sultan Iskandar Muda International Airport'
  );

  // Mengurutkan data pemesanan berdasarkan nama bandara asal
  usort($tiket['pemesanan'], function ($a, $b) use ($bandara) {
    return strcmp($bandara[$a['bandara_asal']], $bandara[$b['bandara_asal']]);
  });
  
  if (!empty($tiket['pemesanan'])) {
    echo '<table>
            <tr>
              <th>Maskapai</th>
              <th>Bandara Asal</th>
              <th>Bandara Tujuan</th>
              <th>Harga Tiket</th>
              <th>Pajak</th>
              <th>Total Harga</th>
            </tr>';
  
    foreach ($tiket['pemesanan'] as $pemesanan) {
      $total_harga = $pemesanan['harga_tiket'];
      $bandara_asal = $pemesanan['bandara_asal'];
      $bandara_tujuan = $pemesanan['bandara_tujuan'];

      // Menghitung pajak bandara asal
      if ($bandara_asal == 'CGK') {
        $total_harga += 50000;
      } elseif ($bandara_asal == 'BDO') {
        $total_harga += 30000;
      } elseif ($bandara_asal == 'MLG' || $bandara_asal == 'SUB') {
        $total_harga += 40000;
      }

      // Menghitung pajak bandara tujuan
      if ($bandara_tujuan == 'DPS') {
        $total_harga += 80000;
      } elseif ($bandara_tujuan == 'UPG') {
        $total_harga += 70000;
      } elseif ($bandara_tujuan == 'INX') {
        $total_harga += 90000;
      } elseif ($bandara_tujuan == 'BTJ') {
        $total_harga += 70000;
      }

      $pajak = $total_harga - $pemesanan['harga_tiket'];

      echo '<tr>
        <td>' . $pemesanan['maskapai'] . '</td>
        <td>' . $bandara[$bandara_asal] . '</td>
        <td>' . $bandara[$bandara_tujuan] . '</td>
        <td>' . $pemesanan['harga_tiket'] . '</td>
        <td>' . $pajak . '</td>
        <td>' . $total_harga . '</td>
      </tr>';
    }

    echo '</table>';
  } else {
    echo 'Belum ada data pemesanan tiket.';
  }
  ?>
</body>
</html>
