# Pemesanan Taxi Online

Ini adalah aplikasi sederhana untuk pemesanan taksi online. Aplikasi ini dibangun menggunakan bahasa PHP dan menggunakan Bootstrap untuk tampilan antarmuka pengguna.

## Fitur

- Pengguna dapat mengisi formulir untuk melakukan pemesanan taksi.
- Pengguna dapat memasukkan nama, nomor HP, jenis mobil, dan jarak tempuh.
- Setelah pengguna mengirim formulir, biaya sewa taksi akan dihitung berdasarkan jarak tempuh.
- Hasil pemesanan akan ditampilkan, termasuk nama pelanggan, nomor HP, jenis mobil yang dipesan, jarak tempuh, dan total biaya sewa.

## Instruksi Kerja

1. Data jenis mobil yang dipesan disimpan dalam variabel `$mobilpesanan` sebagai array satu dimensi.
2. Array `$mobilpesanan` diurutkan secara ascending menggunakan fungsi `sort()`.
3. Berkas CSS Bootstrap terhubung dengan menggunakan tautan `<link>` dalam berkas HTML.
4. Logo Taxi Online dan judul halaman ditampilkan menggunakan elemen `<img>` dan `<span>` dalam elemen `<h3>`.
5. Fungsi `hitung_sewa()` digunakan untuk menghitung biaya sewa taksi berdasarkan jarak tempuh.
6. Perulangan `foreach` digunakan untuk menampilkan dropdown pilihan jenis mobil berdasarkan data pada array `$mobilpesanan`.
7. Data pemesanan diambil dari formulir setelah pengguna menekan tombol "Pesan".
8. Biaya sewa taksi dihitung menggunakan fungsi `hitung_sewa()` dengan memasukkan jarak tempuh sebagai parameter.
9. Hasil pemesanan ditampilkan dalam elemen `<div>` dengan menggunakan variabel `$dataPesanan`.

## Instalasi

1. Salin seluruh isi direktori ke direktori web server lokal Anda.
2. Pastikan server PHP dan MySQL sudah terpasang.
3. Buat database MySQL dan import berkas SQL `database.sql` untuk membuat tabel yang diperlukan.
4. Sesuaikan konfigurasi database pada berkas `config.php` dengan pengaturan server MySQL lokal Anda.

## Catatan

- Pastikan berkas `logo.jpg` berada di lokasi yang benar untuk menampilkan logo Taxi Online.
- Pastikan berkas CSS Bootstrap (`bootstrap.css`) terhubung dengan benar pada berkas HTML.

