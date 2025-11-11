<?php
include 'config.php';
$id = $_GET['id'];

$sql = "DELETE FROM foods WHERE id=$id";
if (mysqli_query($conn, $sql)) {
  echo "<script>
          alert('Data berhasil dihapus!');
          window.location.href = 'index.php';
        </script>";
} else {
  echo "<script>
          alert('Terjadi kesalahan saat menghapus data.');
          window.location.href = 'index.php';
        </script>";
}

mysqli_close($conn);
?>
