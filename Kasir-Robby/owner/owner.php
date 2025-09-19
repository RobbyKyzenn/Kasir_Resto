<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ROBBYRESTO - Owner</title>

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
      animation: slideInLeft 0.6s ease-out;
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
      transition: all 0.3s ease;
      background-color: transparent;
      color: #ecf0f1;
      border: 1px solid #ecf0f1;
    }

    .nav-link.btn:hover,
    .nav-link.active {
      background-color: #f1c40f;
      color: #2c3e50 !important;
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

    .card {
      border-left: 5px solid #f1c40f;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }

    .table thead {
      background-color: #f1c40f;
      color: #2c3e50;
      font-weight: bold;
    }

    .table-hover tbody tr:hover {
      background-color: #fcf3cf;
      transition: 0.3s;
    }

    .btn {
      transition: all 0.3s ease-in-out;
      border-radius: 25px;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .btn-outline-danger:hover {
      background-color: #e74c3c;
      color: #fff;
    }

    .search-bar {
      border-radius: 10px;
      padding: 10px;
    }

    footer {
      font-size: 14px;
      color: #777;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar position-fixed d-flex flex-column px-3" style="width: 250px;">
    <a class="navbar-brand text-center mb-4" href="#">
      <img src="../images/logo.png" alt="Logo" width="60" class="mb-2">
      <h3 class="text-primary">ROBBYRESTO</h3>
    </a>
    <nav class="nav flex-column">
      <a href="owner.php" class="nav-link btn active mb-2">Laporan Order</a>
      <a href="transaksi.php" class="nav-link btn mb-2">Laporan Transaksi</a>
    </nav>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Navbar -->
    <nav class="navbar bg-white mb-4 py-3 px-4">
      <div class="container-fluid">
        <span class="fs-5 fw-semibold">Halaman Owner</span>
        <a href="../index.php" class="btn btn-outline-danger">
          <i class="bi bi-box-arrow-right me-1"></i>Log Out
        </a>
      </div>
    </nav>

    <!-- Data Order -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title">Data Order</h5>
          <a href="#" onclick="printTable()" class="btn btn-secondary">
            <i class="bi bi-printer"></i> Generate Laporan
          </a>
        </div>

        <!-- Search -->
        <div class="row mb-3">
          <div class="col-md-4">
            <input type="text" class="form-control search-bar" id="searchInput" placeholder="Cari Nama Pelanggan...">
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Nama Menu</th>
                <th>Jumlah</th>
                <th>Kode Meja</th>
                <th>Nama User</th>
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
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada data tersedia.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-4">
      <p class="mb-1">&copy; 2025 ROBBYRESTO. All rights reserved.</p>
      <small>Created by ROBBY FABIAN</small>
    </footer>
  </div>

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      const keyword = this.value.toLowerCase();
      document.querySelectorAll("tbody tr").forEach(function (row) {
        const nama = row.children[1].textContent.toLowerCase();
        row.style.display = nama.includes(keyword) ? "" : "none";
      });
    });

    function printTable() {
      const tableHTML = document.querySelector(".table").outerHTML;
      const currentDate = new Date().toLocaleDateString('id-ID');

      const strukHTML = `
        <html>
          <head>
            <title>Laporan Order</title>
            <style>
              body {
                font-family: 'Poppins', sans-serif;
                font-size: 12px;
                margin: 0;
                padding: 20px;
                background-color: #fff;
              }
              .header {
                text-align: center;
                margin-bottom: 20px;
              }
              .header img {
                width: 60px;
                margin-bottom: 5px;
              }
              h2, h5 {
                margin: 0;
                padding: 0;
              }
              table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
              }
              th, td {
                border: 1px solid #000;
                padding: 6px;
                text-align: center;
                font-size: 11px;
              }
              .footer {
                text-align: right;
                font-size: 11px;
                margin-top: 30px;
              }
            </style>
          </head>
          <body>
            <div class="header">
              <img src="../images/logo.png" alt="Logo">
              <h2>ROBBYRESTO</h2>
              <h5>Laporan Order</h5>
              <small>Tanggal Cetak: ${currentDate}</small>
            </div>
            ${tableHTML}
            <div class="footer">
              Dicetak oleh: <strong>Owner</strong>
            </div>
          </body>
        </html>
      `;

      const printWindow = window.open('', '', 'width=800,height=600');
      printWindow.document.write(strukHTML);
      printWindow.document.close();
      printWindow.print();
    }
  </script>
</body>

</html>
