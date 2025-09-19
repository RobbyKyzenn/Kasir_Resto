<?php
include '../koneksi.php';

$query_menu = "SELECT * FROM menu";
$result_menu = mysqli_query($koneksi, $query_menu);

$query_meja = "SELECT * FROM meja";
$result_meja = mysqli_query($koneksi, $query_meja);

$query_user = "SELECT * FROM user WHERE level='waiter'";
$result_user = mysqli_query($koneksi, $query_user);

if (isset($_POST['submit'])) {
    $namaPelanggan = $_POST['namaPelanggan'];
    $idMeja = $_POST['idMeja'];
    $idUser = $_POST['idUser'];
    $menu = $_POST['menu'];
    $jumlah = $_POST['jumlah'];

    if (empty($namaPelanggan) || empty($idMeja) || empty($idUser) || empty($menu)) {
        echo "<script>alert('Semua data harus diisi!');</script>";
    } else {
        $query_pelanggan = "INSERT INTO pelanggan (namaPelanggan) VALUES ('$namaPelanggan')";
        mysqli_query($koneksi, $query_pelanggan);
        $idPelanggan = mysqli_insert_id($koneksi);

        foreach ($menu as $idMenu) {
            $jumlah_menu = isset($jumlah[$idMenu]) ? (int)$jumlah[$idMenu] : 0;
            if ($jumlah_menu > 0) {
                $query = "INSERT INTO pesanan (idMenu, idPelanggan, jumlah, idMeja, idUser)
                          VALUES ('$idMenu', '$idPelanggan', '$jumlah_menu', '$idMeja', '$idUser')";
                mysqli_query($koneksi, $query);
            }
        }

        header("Location: order.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pesanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: url('../images/bakar.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Quicksand', sans-serif;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      min-height: 100vh;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(18px);
      border-radius: 20px;
      padding: 35px 30px;
      width: 100%;
      max-width: 700px;
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
    }

    h3 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .form-control,
    .form-select,
    .jumlah-menu {
      background: rgba(255, 255, 255, 0.7);
      color: #333;
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 12px;
    }

    .form-select option {
      color: #000;
    }

    .form-control:focus,
    .form-select:focus {
      background: rgba(255, 255, 255, 0.9);
      color: #000;
      border-color: #667eea;
      box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.3);
    }

    label {
      color: #fff;
      font-weight: 500;
    }

    .menu-list {
      max-height: 250px;
      overflow-y: auto;
      padding: 10px;
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }

    .jumlah-menu {
      width: 70px;
      text-align: center;
    }

    .btn {
      width: 100%;
      padding: 10px;
      font-weight: 600;
      text-transform: uppercase;
      border-radius: 25px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #5a67d8, #6b46c1);
    }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
    }

    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.4);
    }

    .button-group {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-top: 25px;
    }
  </style>
</head>

<body>
  <div class="glass-card">
    <h3><i class="bi bi-cart-plus me-2"></i>Tambah Pesanan</h3>
    <form method="POST" onsubmit="return validateForm()">
      <div class="form-group mb-3">
        <label for="namaPelanggan">Nama Pelanggan</label>
        <input type="text" class="form-control" id="namaPelanggan" name="namaPelanggan" placeholder="Nama Pelanggan">
      </div>

      <div class="form-group mb-3">
        <label for="menu">Pilih Menu</label>
        <div class="menu-list">
          <?php while($row_menu = mysqli_fetch_assoc($result_menu)) { ?>
            <div class="menu-item">
              <input type="checkbox" id="menu_<?php echo $row_menu['idMenu']; ?>" name="menu[]" value="<?php echo $row_menu['idMenu']; ?>">
              <label for="menu_<?php echo $row_menu['idMenu']; ?>"><?php echo $row_menu['namaMenu']; ?></label>
              <input type="number" min="0" class="form-control jumlah-menu" name="jumlah[<?php echo $row_menu['idMenu']; ?>]" placeholder="0">
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="form-group mb-3">
        <label for="idMeja">Pilih Meja</label>
        <select class="form-select" id="idMeja" name="idMeja">
          <option value="">-- Pilih Meja --</option>
          <?php while($row_meja = mysqli_fetch_assoc($result_meja)) { ?>
            <option value="<?php echo $row_meja['idMeja']; ?>"><?php echo $row_meja['kodeMeja']; ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group mb-3">
        <label for="idUser">Pilih User</label>
        <select class="form-select" id="idUser" name="idUser">
          <option value="">-- Pilih User --</option>
          <?php while($row_user = mysqli_fetch_assoc($result_user)) { ?>
            <option value="<?php echo $row_user['idUser']; ?>"><?php echo $row_user['namaUser']; ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="button-group">
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
        <a href="order.php" class="btn btn-secondary text-center">Kembali</a>
      </div>
    </form>
  </div>

  <script>
    function validateForm() {
      const namaPelanggan = document.getElementById("namaPelanggan").value.trim();
      const idMeja = document.getElementById("idMeja").value;
      const idUser = document.getElementById("idUser").value;
      const menuChecked = document.querySelectorAll('input[name="menu[]"]:checked').length;

      if (!namaPelanggan || !idMeja || !idUser || menuChecked === 0) {
        alert("Semua data harus diisi!");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
