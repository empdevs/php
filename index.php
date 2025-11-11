<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Input Makanan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .form-container {
      background-color: #fff;
      padding: 25px 35px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 320px;
      margin-bottom: 40px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
      color: #444;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
      border-color: #007BFF;
      outline: none;
    }

    button {
      width: 100%;
      background-color: #007BFF;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #0056b3;
    }

    table {
      border-collapse: collapse;
      width: 80%;
      max-width: 800px;
      background-color: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #007BFF;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }
      .action-btn {
      padding: 6px 10px;
      margin-right: 5px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      color: white;
    }
    .edit { background-color: #28a745; }
    .edit:hover { background-color: #1e7e34; }
    .delete { background-color: #dc3545; }
    .delete:hover { background-color: #c82333; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Input Data Makanan</h2>
    <form action="save_food.php" method="POST">
      <label>Nama Makanan:</label><br>
      <input type="text" name="name" required><br>

      <label>Kategori:</label><br>
      <input type="text" name="category" required><br>

      <label>Harga:</label><br>
      <input type="number" name="price" step="0.01" required><br>

      <button type="submit">Simpan</button>
    </form>
  </div>
   <!-- Tabel Data Makanan -->
  <h2>Daftar Makanan</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nama Makanan</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM foods ORDER BY id DESC");
    if ($result && mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['category']}</td>
                <td>Rp " . number_format($row['price'], 2, ',', '.') . "</td>
                <td style='text-align:center;'>
                  <a href='edit_food.php?id={$row['id']}' style='display:inline-block; background-color:#28a745; color:white; padding:6px 10px; border-radius:6px; text-decoration:none; margin-right:5px;'>Edit</a>
                  <a href='delete_food.php?id={$row['id']}' 
                    onclick=\"return confirm('Apakah yakin data akan dihapus?')\" 
                    style='display:inline-block; background-color:#dc3545; color:white; padding:6px 10px; border-radius:6px; text-decoration:none;'>Hapus</a>
                </td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='4' style='text-align:center;'>Belum ada data makanan</td></tr>";
    }
    mysqli_close($conn);
    ?>
  </table>
</body>
</html>
