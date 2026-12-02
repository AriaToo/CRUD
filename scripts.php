<?php
$db = mysqli_connect("db", "alan", "secret", "phpdasar");

$hasil = mysqli_query($db, "SELECT * FROM daigoku");
$no = 0;

function query($query)
{
    global $db;
    $hasil = mysqli_query($db, $query);
    $datas = [];

    while ($data = mysqli_fetch_object($hasil)) {
        $datas[] = $data;
    }
    return $datas;
}
function add($value)
{
    global $db;
    $nrp = htmlspecialchars($value["nrp"]);
    $nama = htmlspecialchars($value["nama"]);
    $email = htmlspecialchars($value["email"]);
    $jurusan = htmlspecialchars($value["jurusan"]);
    $gambar = upload();
    if ($gambar === false ){
      return false;
    }


    $insert = "INSERT INTO daigoku VALUES
            (NULL, '$nrp', '$nama', '$email', '$jurusan', '$gambar')
        ";
    mysqli_query($db, $insert);

    return mysqli_affected_rows($db);
}

function upload() {
  $fileName = $_FILES['gambar']['name'];
  $fileSize = $_FILES['gambar']['size'];
  $fileError = $_FILES['gambar']['error'];
}

function del($id) {
    global $db;
    mysqli_query($db, "DELETE FROM daigoku WHERE id = $id");
    return mysqli_affected_rows($db);
}

function edit($value) {
    global $db;
    $id = $value["id"];
    $nrp = htmlspecialchars($value["nrp"]);
    $nama = htmlspecialchars($value["nama"]);
    $email = htmlspecialchars($value["email"]);
    $jurusan = htmlspecialchars($value["jurusan"]);
    $gambar = htmlspecialchars($value["gambar"]);

    $insert = "UPDATE daigoku SET
                nrp = '$nrp',
                nama = '$nama',
                email = '$email',
                jurusan = '$jurusan',
                gambar = '$gambar'
            WHERE id = $id
                ";
    mysqli_query($db, $insert);

    return mysqli_affected_rows($db);
}

function find($keyword) {
    $search = "SELECT * FROM daigoku WHERE nama LIKE '%$keyword%' OR nrp LIKE '%$keyword$' OR email LIKE '%$keyword%' OR jurusan LIKE '%$keyword%'";
    return query($search);
}
?>
