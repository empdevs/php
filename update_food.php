<?php
include 'config.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];

$sql = "UPDATE foods SET name='$name', category='$category', price='$price' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
  echo "<script>
          alert('Data berhasil diperbarui!');
          window.location.href = 'index.php';
        </script>";
} else {
  echo "<script>
          alert('Terjadi kesalahan saat memperbarui data.');
          window.location.href = 'index.php';
        </script>";
}

mysqli_close($conn);
?>
