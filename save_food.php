<?php
include 'config.php';

mysqli_report(MYSQLI_REPORT_OFF);

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];

$sql = "INSERT INTO foods (name, category, price) VALUES ('$name', '$category', '$price')";
$isSuccess = mysqli_query($conn, $sql);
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

mysqli_close($conn);
?>
