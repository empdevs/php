<?php
include 'Food.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];

$food = new Food();

$isSuccess = $food->update($name, $category, $price, $id);

if ($isSuccess) {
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
