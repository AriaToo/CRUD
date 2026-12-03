<?php
require "scripts.php";

$id = $_GET["id"];
$ganti = query("SELECT * FROM daigoku WHERE id = $id")[0];

if (isset($_POST["submit"])) {
    if (edit($_POST) > 0) {
        echo "
              <script>
                alert('Data Berhasil Diubah!');
                document.location.href = 'catatan.php';
              </script>
             ";
    } else {
        echo "
            <script>
            alert('Data Gagal Diubah, Silahkan Dicoba Kembali!');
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

<h1>Ubah Data Murid</h1>

<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $ganti->id; ?>">
    <input type="hidden" name="gambarLama" value="<?= $ganti->gambar; ?>">
    <ul>
        <li>
            <label for="nrp">NRP : </label>
            <input type="text" name="nrp" id="nrp" required value="<?= $ganti->nrp; ?>">
        </li>
        <li>
            <label for="nama">Nama : </label>
            <input type="text" name="nama" id="nama" required value="<?= $ganti->nama; ?>">
        </li>
        <li>
            <label for="email">E-mail : </label>
            <input type="text" name="email" id="email" required value="<?= $ganti->email; ?>">
        </li>
        <li>
            <label for="jurusan">Jurusaan : </label>
            <input type="text" name="jurusan" id="jurusan" required value="<?= $ganti->jurusan; ?>">
        </li>
        <li>
            <label for="gambar">Gambar : </label>
            <img src="img/ <?= $ganti->gambar; ?>" width="50px" alt="">
            <input type="file" name="gambar" id="gambar" required>
        </li>
        <li>
            <button type="submit" name="submit">Ubah</button>
        </li>
    </ul>
</form>

</body>
</html>
