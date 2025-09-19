<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order - ROBBYRESTO</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fafb;
      overflow-x: hidden;
    }

    @keyframes slideInLeft {
      0% {
        transform: translateX(-100%);
        opacity: 0;
      }
      100% {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes fadeInUp {
      0% {
        transform: translateY(20px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .sidebar {
      min-height: 100vh;
      background: linear-gradient(180deg, #2c3e50, #34495e);
      padding-top: 1rem;
      animation: slideInLeft 0.7s ease-out;
      color: #ecf0f1;
    }

    .sidebar .navbar-brand {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar .navbar-brand h3 {
      color: #f1c40f;
      font-weight: bold;
    }

    .nav-link.btn {
      font-size: 1rem;
      padding: 12px 20px;
      border-radius: 10px;
      background-color: transparent;
      color: #ecf0f1;
      border: 1px solid #ecf0f1;
      transition: all 0.3s ease;
    }

    .nav-link.btn:hover {
      background-color: #f1c40f;
      color: #2c3e50;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(241, 196, 15, 0.6);
    }

    .content {
      margin-left: 250px;
      padding: 2rem;
      animation: fadeInUp 1s ease-out;
    }

    .navbar {
      background-color: #ffffff;
      border-bottom: 1px solid #dee2e6;
    }

    .table-container {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      border-left: 5px solid #f1c40f;
    }

    .table thead {
      background-color: #f1c40f;
      color: #2c3e50;
      font-weight: bold;
    }

    .table-hover tbody tr:hover {
      background-color: #fdf6e3;
      transition: 0.3s;
    }

    .btn {
      transition: all 0.3s ease-in-out;
      padding: 10px 20px;
      border-radius: 25px;
      font-size: 1rem;
      font-weight: 600;
    }

    .btn-sm {
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 0.85rem;
    }

    .btn-danger:hover {
      background-color: #e74c3c;
      transform: scale(1.05) rotate(-2deg);
    }

    .btn-warning:hover {
      background-color: #f39c12;
      transform: scale(1.05);
    }

    .search-input {
      max-width: 300px;
      border-radius: 10px;
      padding: 10px;
      border: 1px solid #ced4da;
    }

    footer {
      font-size: 14px;
      color: #777;
    }

    .modal-header {
      background-color: #f1f3f5;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar position-fixed d-flex flex-column px-3" style="width: 250px;">
    <a class="navbar-brand text-center mb-4" href="#">
      <img src="../images/logo.png" alt="Logo" width="60" class="mb-2" />
      <h3 class="text-primary">ROBBYRESTO</h3>
    </a>
    <nav class="nav flex-column">
      <a href="waiter.php" class="nav-link btn mb-2">Entri Barang</a>
      <a href="order.php" class="nav-link btn mb-2">Entri Order</a>
    </nav>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Navbar -->
    <nav class="navbar px-4 py-3">
      <div class="container-fluid">
        <span class="fw-semibold fs-5">Halaman Waiter</span>
        <a href="../index.php" class="btn btn-outline-danger">
          <i class="bi bi-box-arrow-left me-1"></i>Log Out
        </a>
      </div>
    </nav>

    <!-- Table -->
    <div class="table-container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Order</h5>
        <a href="tambahOrder.php" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Order</a>
      </div>

      <div class="mb-3">
        <input type="text" class="form-control search-input" id="searchInput" placeholder="Cari Nama Pelanggan...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>No.</th>
              <th>Nama Pelanggan</th>
              <th>Nama Menu</th>
              <th>Jumlah</th>
              <th>Kode Meja</th>
              <th>Nama User</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = "SELECT * FROM pesanan";
            $result = $koneksi->query($query);

            if ($result && $result->num_rows > 0) {
              $no = 1;
              while ($row = $result->fetch_assoc()) {
                $namaMenu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT namaMenu FROM menu WHERE idMenu = '{$row['idMenu']}'"))['namaMenu'];
                $kodeMeja = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT kodeMeja FROM meja WHERE idMeja = '{$row['idMeja']}'"))['kodeMeja'];
                $namaPelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT namaPelanggan FROM pelanggan WHERE idPelanggan = '{$row['idPelanggan']}'"))['namaPelanggan'];
                $namaUser = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT namaUser FROM user WHERE idUser = '{$row['idUser']}'"))['namaUser'];
            ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $namaPelanggan; ?></td>
                  <td><?= $namaMenu; ?></td>
                  <td><?= $row['jumlah']; ?></td>
                  <td><?= $kodeMeja; ?></td>
                  <td><?= $namaUser; ?></td>
                  <td>
                    <a href="editOrder.php?idPesanan=<?= $row['idPesanan']; ?>" class="btn btn-warning btn-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['idPesanan']; ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>

                <!-- Modal Hapus -->
                <div class="modal fade" id="hapusModal<?= $row['idPesanan']; ?>" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        Yakin ingin menghapus pesanan <strong><?= $namaPelanggan; ?></strong>?
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <a href="hapusOrder.php?idPesanan=<?= $row['idPesanan']; ?>" class="btn btn-danger">Hapus</a>
                      </div>
                    </div>
                  </div>
                </div>
            <?php
              }
            } else {
              echo "<tr><td colspan='7' class='text-center text-muted'>Tidak ada data pesanan.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <footer class="text-center mt-4">
      <p class="mb-1">&copy; 2025 ROBBYRESTO. All rights reserved.</p>
      <small>Created by ROBBY FABIAN</small>
    </footer>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      const keyword = this.value.toLowerCase();
      document.querySelectorAll("tbody tr").forEach(row => {
        const nama = row.children[1].textContent.toLowerCase();
        row.style.display = nama.includes(keyword) ? "" : "none";
      });
    });
  </script>
</body>

</html>
