<?php
require "scripts.php";
$mahasiswa = query("SELECT * FROM daigoku ORDER BY id DESC");
if (isset($_POST["find"])) {
    $mahasiswa = find($_POST["keyword"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <a href="add.php">Tambah Data</a>

    <form action="" method="POST">
        <input type="text" name="keyword" autofocus placeholder="Cari Data" autocomplete="off">
        <button type="submit" name="find">Find</button>
    </form>

	<table border="1" cellpadding="10" cellspacing="0">
	    <tr>
			<th>Number</th>
			<th>Action</th>
			<th>Picture</th>
			<th>NRP</th>
			<th>Name</th>
			<th>Email</th>
			<th>Speciality</th>
		</tr>

		<?php foreach ($mahasiswa as $data): ?>
    		<tr>
                <?php $no++; ?>
          		<td><?= $no ?></td>
          		<td>
                    <a href="ubah.php?id=<?= $data->id;?>">Edit</a>
                    <a href="hapus.php?id=<?= $data->id; ?>" onclick="return confirm('Konfirmasi Penghapusan Data?')">Delete</a>
                </td>
          		<td><img src="img/<?= $data->gambar; ?>" width="50px" alt=""></td>
          		<td><?= $data->nrp ?></td>
          		<td><?= $data->nama ?></td>
          		<td><?= $data->email ?></td>
          		<td><?= $data->jurusan ?></td>
    		</tr>
		<?php endforeach; ?>
	</table>
</body>
</html>
