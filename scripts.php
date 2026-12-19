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

    if (!$gambar){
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
  $tmpName = $_FILES['gambar']['tmp_name'];

  if ($fileError === 4){
      echo "<script>
                alert('Pilih satu gambar terlebih dahulu');
            </script>";
    return false;
  }
  $validimgext = ['jpg', 'jpeg', 'png'];
  $imgext = explode('.', $fileName);
  $extconv = strtolower(end($imgext));
  if (!in_array($extconv, $validimgext)){
      echo "<script>
                alert('Gambar yang dipilih harus berupa jpg, jpeg, dan png!');
            </script>";
            return false;
  }
  if ($fileSize > 5000000) {
      echo "<script>
                alert('Gambar yang anda pilih terlalu besar!');
            </script>";
            return false;
  }
  $newFileName = uniqid();
  $newFileName .= '.';
  $newFileName .= $extconv;
  move_uploaded_file($tmpName, 'img/' . $newFileName);
  return $newFileName;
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
    $gambarLama = htmlspecialchars($value["gambarLama"]);
    if($_FILES['gambar']['error'] === UPLOAD_ERR_NO_FILE){
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }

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
