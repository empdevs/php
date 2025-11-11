<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM foods WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Makanan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background: #fff;
      padding: 25px 35px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 320px;
    }
    input, button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    button {
      background-color: #007BFF;
      color: white;
      border: none;
      cursor: pointer;
    }
    button:hover { background-color: #0056b3; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Edit Data Makanan</h2>
    <form action="update_food.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
      
      <label>Nama Makanan:</label>
      <input type="text" name="name" value="<?php echo $data['name']; ?>" required>

      <label>Kategori:</label>
      <input type="text" name="category" value="<?php echo $data['category']; ?>" required>

      <label>Harga:</label>
      <input type="number" name="price" step="0.01" value="<?php echo $data['price']; ?>" required>

      <button type="submit" onclick="return confirm('Apakah yakin data akan diupdate?')">Update</button>
    </form>
  </div>
</body>
</html>
