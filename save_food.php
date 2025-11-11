<?php
include 'Food.php';

$food = new Food();

mysqli_report(MYSQLI_REPORT_OFF);

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];

$isSuccess = $food->create($name, $category, $price);
if ($isSuccess) {
     echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href = 'index.php';
          </script>";
} else {
      echo "<script>
            alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
            window.location.href = 'index.php';
          </script>";
}

?>
