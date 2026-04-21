<?php
    // Instruksi Kerja Nomor 1.
    // Variabel $mobilpesanan berisi data jenis mobil yang dipesan dalam bentuk array satu dimensi.
    $mobilpesanan = ["Avanza", "Rush", "Alphard", "Innova", "Fortuner"];
    // Instruksi Kerja Nomor 2.
    // Mengurutkan array $mobilpesanan secara Ascending.
    sort($mobilpesanan);

    // Instruksi Kerja Nomor 5.
    function hitung_sewa($jarak) {
        /**
         * Menghitung biaya sewa taxi berdasarkan jarak tempuh.
         *
         * @param float $jarak Jarak dalam kilometer.
         *
         * @return float Biaya sewa total.
         */
        $biaya_per_km = 1000; // Biaya sewa per kilometer
        $biaya_per_km_berikutnya = 5000; // Biaya sewa per kilometer setelah 10 kilometer
        $total_biaya = 0;
        if ($jarak <= 10) {
            $total_biaya = $jarak * $biaya_per_km;
        } else {
            $total_biaya = (10 * $biaya_per_km) + (($jarak - 10) * $biaya_per_km_berikutnya);
        }
        return $total_biaya;
    }
       // Fungsi untuk menyimpan data pesanan ke file JSON
       function simpanDataKeJSON($dataPesanan) {
        // Baca file JSON
        $file = file_get_contents('data.json');

        // Decode file JSON menjadi array
        $data = json_decode($file, true);

        // Tambahkan data pesanan baru ke array
        $data[] = $dataPesanan;

        // Encode array menjadi JSON
        $json = json_encode($data, JSON_PRETTY_PRINT);

        // Simpan JSON ke file
        file_put_contents('data.json', $json);
    }

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Taxi Online</title>
    <!-- Instruksi Kerja Nomor 3. -->
    <!-- Menghubungkan dengan library/berkas CSS. -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    
    <style>
        .logo {
            display: inline-block;
            vertical-align: middle;
            width: 50px; /* Ubah sesuai ukuran yang diinginkan */
            height: 50px; /* Ubah sesuai ukuran yang diinginkan */
        }
        
        .title {
            display: inline-block;
            vertical-align: middle;
            margin-left: 10px;
            font-size: 24px; /* Ubah sesuai ukuran yang diinginkan */
        }
    </style>
</head>
<body>
<div class="container border">
    <!-- Menampilkan judul halaman -->
    <h3>
        <img src="logo.jpg" alt="Logo Taxi Online" class="logo">
        <span class="title">Pemesanan Taxi Online</span>
    </h3>
    
    <!-- Form untuk memasukkan data pemesanan. -->
    <form action="index.php" method="post" id="formPemesanan">
        <div class="row">
            <!-- Masukkan data nama pelanggan. Tipe data text. -->
            <div class="col-lg-2"><label for="nama">Nama Pelanggan:</label></div>
            <div class="col-lg-2"><input type="text" id="nama" name="nama"></div>
        </div>
        <div class="row">
            <!-- Masukkan data nomor HP pelanggan. Tipe data number. -->
            <div class="col-lg-2"><label for="noHP">Nomor HP:</label></div>
            <div class="col-lg-2"><input type="number" id="noHP" name="noHP"></div>
        </div>
        <div class="row">
            <!-- Masukkan jenis mobil yang dipesan. Pilihan menggunakan dropdown. -->
            <div class="col-lg-2"><label for="mobil">Jenis Mobil:</label></div>
            <div class="col-lg-2">
                <select id="mobil" name="mobil">
                    <?php
                        // Instruksi Kerja Nomor 4.
                        // Menampilkan pilihan jenis mobil dari array $mobilpesanan.
                        foreach ($mobilpesanan as $mobil) {
                            echo "<option value='".$mobil."'>".$mobil."</option>";
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class="row">
            <!-- Masukkan jarak tempuh dalam kilometer. Tipe data number. -->
            <div class="col-lg-2"><label for="jarak">Jarak Tempuh (km):</label></div>
            <div class="col-lg-2"><input type="number" id="jarak" name="jarak"></div>
        </div>
        <div class="row">
            <!-- Tombol untuk melakukan pemesanan. -->
            <div class="col-lg-2">
                <input type="submit" name="Pesan" value="Pesan" class="btn btn-primary">
            </div>
        </div>
    </form>
    <?php
 
        // Kode berikut dieksekusi setelah tombol Pesan ditekan.
        if (isset($_POST['Pesan'])) {
            // Variabel $dataPesanan berisi data-data pemesanan dari form dalam bentuk array.
            $dataPesanan = array(
                'nama' => $_POST['nama'],
                'noHP' => $_POST['noHP'],
                'mobil' => $_POST['mobil'],
                'jarak' => $_POST['jarak']
            );
    
            $jarak_tempuh = $_POST['jarak'];
    
            // Instruksi Kerja Nomor 7 (Percabangan)
            if (isset($_POST["jarak"]) && !empty($_POST["jarak"])) {
                $jarak = floatval($jarak_tempuh);
    
                // Gunakan pencabangan untuk menghitung biaya sewa taksi berdasarkan $jarak_tempuh
                // Gunakan fungsi hitung_sewa untuk menghitung biaya sewa taksi sesuai INSTRUKSI KERJA #8
                $tagihan = hitung_sewa($jarak);
    
                // Simpan hasil penghitungan biaya sewa dalam variabel $tagihan sesuai INSTRUKSI KERJA #9
                $dataPesanan["tagihan"] = $tagihan;
    
                // Simpan data pesanan ke file JSON
                simpanDataKeJSON($dataPesanan);
    
                // Menampilkan data pemesanan dan total biaya sewa.
                // KODE DI BAWAH INI TIDAK PERLU DIMODIFIKASI!!!
                echo "
                    <br/>
                    <div class='container'>
                        <div class='row'>
                            <!-- Menampilkan nama pelanggan. -->
                            <div class='col-lg-2'>Nama Pelanggan:</div>
                            <div class='col-lg-2'>".$dataPesanan['nama']."</div>
                        </div>
                        <div class='row'>
                            <!-- Menampilkan nomor HP pelanggan. -->
                            <div class='col-lg-2'>Nomor HP:</div>
                            <div class='col-lg-2'>".$dataPesanan['noHP']."</div>
                        </div>
                        <div class='row'>
                            <!-- Menampilkan jenis mobil yang dipesan. -->
                            <div class='col-lg-2'>Jenis Mobil:</div>
                            <div class='col-lg-2'>".$dataPesanan['mobil']."</div>
                        </div>
                        <div class='row'>
                            <!-- Menampilkan jarak tempuh dan biaya sewa. -->
                            <div class='col-lg-2'>Jarak Tempuh:</div>
                            <div class='col-lg-2'>".$dataPesanan['jarak']." km</div>
                        </div>
                        <div class='row'>
                            <div class='col-lg-2'>Total Biaya Sewa:</div>
                            <div class='col-lg-2'>Rp ".$dataPesanan['tagihan']."</div>
                        </div>
                    </div>
                ";
            } else {
                echo "<div class='container'><p class='text-danger'>Mohon masukkan jarak tempuh yang valid.</p></div>";
            }
        }
    ?>
</div>
</body>
</html>
