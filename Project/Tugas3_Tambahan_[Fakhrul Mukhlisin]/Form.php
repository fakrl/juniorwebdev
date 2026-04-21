<!DOCTYPE html>
<html>
<head>
    <title>Form Data Mahasiswa</title>
    
    <!-- Menyisipkan file CSS -->
    <link rel="stylesheet" type="text/css" href="style.css"> 
</head>
<body>
    <div class="form-container">

        <!-- Judul form -->
        <h2>Form Data Mahasiswa</h2> 
        <form method="post" action="">

            <!-- Label untuk input -->
            <label for="nim">NIM:</label> 
            <input type="text" name="nim" id="nim" required>

            <label for="nama">Nama Lengkap:</label> 
            <input type="text" name="nama" id="nama" required>

            <label for="kelas">Kelas:</label> 
            <input type="text" name="kelas" id="kelas" required>

            <!-- Opsi Agama -->
            <label for="agama">Agama:</label> \
            <select name="agama" id="agama">
                <option value="Islam">Islam</option> 
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
            </select>

            <!-- Label untuk radio button Jenis Kelamin -->
            <label>Jenis Kelamin:</label> 
            <label><input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki</label> 
            <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label> 

            <!-- Label untuk checkbox Hobi -->
            <label for="hobi">Hobi:</label> 
            <div class="checkbox-container">
                <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
                <label><input type="checkbox" name="hobi[]" value="Bermain Game"> Bermain Game</label>
                <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label> 
                <label><input type="checkbox" name="hobi[]" value="Nonton Film"> Nonton Film</label> 
            </div>

            <!-- Label untuk textarea Komentar -->
            <label for="komentar">Komentar:</label> 
            <textarea name="komentar" id="komentar" rows="4"></textarea>

            <!-- Tombol Proses dan Kosongkan -->
            <div class="btn-container">
                <input type="submit" name="submit" value="Proses"> 
                <input type="reset" value="Kosongkan"> 
            </div>
        </form>
    </div>
</body>
</html>
