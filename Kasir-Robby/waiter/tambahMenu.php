<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
    $namaMenu = $_POST['namaMenu'];
    $harga = $_POST['harga'];
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $folder = "../Menu/";

    if (empty($namaMenu) || empty($harga) || empty($gambar)) {
        echo "<script>alert('Semua field harus diisi');</script>";
    } else {
        // Buat folder jika belum ada
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        // Pindahkan file gambar ke folder Menu/
        $pathTujuan = $folder . basename($gambar);
        if (move_uploaded_file($tmp_name, $pathTujuan)) {
            $query = "INSERT INTO menu (namaMenu, harga, gambar) VALUES ('$namaMenu', '$harga', '$gambar')";
            $result = $koneksi->query($query);

            if ($result) {
                header("Location: waiter.php");
                exit;
            } else {
                echo "Gagal menyimpan data menu ke database.";
            }
        } else {
            echo "Gagal mengunggah file gambar.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Menu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
        background: url('../images/bakar.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Quicksand', sans-serif;
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(18px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      width: 400px;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
      position: relative;
    }

    .glass-card h3 {
      text-align: center;
      font-weight: 600;
      margin-bottom: 30px;
      color: #ffffff;
      letter-spacing: 1px;
    }

    .form-control,
    .form-control:focus {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 12px;
    }

    label {
      color: #fff;
      font-weight: 500;
    }

    ::placeholder {
      color: #f0f0f0;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      border-radius: 25px;
      padding: 12px;
      font-weight: 600;
      text-transform: uppercase;
      transition: 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #5a67d8, #6b46c1);
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
      border-radius: 25px;
      padding: 12px;
      font-weight: 600;
    }

    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.4);
    }

    .form-group {
      margin-bottom: 20px;
    }

    input[type="file"]::file-selector-button {
      background-color: #ffffff30;
      border: none;
      color: white;
      padding: 6px 12px;
      border-radius: 8px;
      cursor: pointer;
    }

    input[type="file"]::file-selector-button:hover {
      background-color: #ffffff50;
    }
  </style>
</head>

<body>
  <div class="glass-card">
    <h3><i class="bi bi-plus-circle-dotted me-2"></i>Tambah Menu</h3>
    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
      <div class="form-group">
        <label for="namaMenu">Nama Menu</label>
        <input type="text" class="form-control" id="namaMenu" name="namaMenu" placeholder="Contoh: Nasi Goreng">
      </div>
      <div class="form-group">
        <label for="gambar">Upload Gambar</label>
        <input type="file" class="form-control" id="gambar" name="gambar" required>
      </div>
      <div class="form-group">
        <label for="harga">Harga</label>
        <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: 15000">
      </div>
      <div class="d-grid gap-2 mt-4">
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
        <a href="waiter.php" class="btn btn-secondary text-center">Kembali</a>
      </div>
    </form>
  </div>

  <script>
    function validateForm() {
      const namaMenu = document.getElementById("namaMenu").value.trim();
      const harga = document.getElementById("harga").value.trim();
      if (!namaMenu || !harga) {
        alert("Nama Menu dan Harga tidak boleh kosong!");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
