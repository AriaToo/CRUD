<?php
require "scripts.php";

$id = $_GET["id"];

if (del($id) > 0) {
    echo "
          <script>
            alert('Data Berhasil Dihapus!');
            document.location.href = 'catatan.php';
          </script>
         ";
} else {
    "
          <script>
            alert('Data Gagal Dihapus!');
            document.location.href = 'catatan.php';
          </script>
         ";
}
?>
