<?php
include 'Food.php';
$id = $_GET['id'];
$food = new Food();
$isSuccess = $food->delete($id);
if ($isSuccess) {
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
