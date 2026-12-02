<?php
require "scripts.php";

if (isset($_POST["submit"])) {
    if (add($_POST) > 0) {
        echo "
              <script>
                alert('Data Berhasil Ditambahkan!');
                document.location.href = 'catatan.php';
              </script>
             ";
    } else {
        echo "
            <script>
            alert('Data Gagal Ditambahkan, Silahkan Dicoba Kembali!');
            </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Tambahkan Data Mahasiswa</title>
</head>
<body>

<h1>Tambah Data Murid</h1>

<form action="" method="post" enctype="multipart/form-data">
    <ul>
        <li>
            <label for="nrp">NRP : </label>
            <input type="text" name="nrp" id="nrp" required>
        </li>
        <li>
            <label for="nama">Nama : </label>
            <input type="text" name="nama" id="nama" required>
        </li>
        <li>
            <label for="email">E-mail : </label>
            <input type="text" name="email" id="email" required>
        </li>
        <li>
            <label for="jurusan">Jurusaan : </label>
            <input type="text" name="jurusan" id="jurusan" required>
        </li>
        <li>
            <label for="gambar">Gambar : </label>
            <input type="file" name="gambar" id="gambar">
        </li>
        <li>
            <button type="submit" name="submit">Tambah</button>
        </li>
    </ul>
</form>

</body>
</html>
