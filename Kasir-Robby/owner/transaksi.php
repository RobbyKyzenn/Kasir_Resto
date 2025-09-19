<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin - ROBBYRESTO</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fafb;
      overflow-x: hidden;
    }

    /* Animasi */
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

    /* Sidebar */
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
      transition: all 0.3s ease;
      background-color: transparent;
      color: #ecf0f1;
      border: 1px solid #ecf0f1;
    }

    .nav-link.btn:hover {
      background-color: #f1c40f;
      color: #2c3e50;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(241, 196, 15, 0.6);
    }

    /* Konten */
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

    /* Tabel */
    .table thead {
      background-color: #f1c40f;
      color: #2c3e50;
      font-weight: bold;
    }

    .table-hover tbody tr:hover {
      background-color: #fdf6e3;
      transition: 0.3s;
    }

    .table td,
    .table th {
      vertical-align: middle;
      padding: 12px;
    }

    /* Tombol */
    .btn {
      transition: all 0.3s ease-in-out;
      padding: 10px 20px;
      border-radius: 25px;
      font-size: 1rem;
      font-weight: 600;
    }

    .btn:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-danger:hover {
      background-color: #e74c3c;
      transform: scale(1.05) rotate(-2deg);
    }

    .btn-warning:hover {
      background-color: #f39c12;
      transform: scale(1.05);
    }

    .btn-outline-danger:hover {
      background-color: #e74c3c;
      border-color: #e74c3c;
      color: #fff;
    }

    .btn-sm {
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 0.85rem;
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
      <a href="owner.php" class="nav-link btn mb-2">Laporan Order</a>
      <a href="transaksi.php" class="nav-link btn active mb-2">Laporan Transaksi</a>
    </nav>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Navbar -->
    <nav class="navbar px-4 py-3">
      <div class="container-fluid">
        <span class="fw-semibold fs-5">Halaman Owner</span>
        <a href="../index.php" class="btn btn-outline-danger">
          <i class="bi bi-box-arrow-left me-1"></i>Log Out
        </a>
      </div>
    </nav>

    <!-- Tabel -->
    <div class="table-container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Transaksi</h5>
        <a href="#" onclick="printTable()" class="btn btn-secondary">
          <i class="bi bi-printer"></i> Generate Laporan
        </a>
      </div>

      <div class="mb-3">
        <input type="text" class="form-control search-input" id="searchInput" placeholder="Cari ID Pesanan..." />
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>No.</th>
              <th>ID Pesanan</th>
              <th>Total</th>
              <th>Bayar</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = "SELECT * FROM transaksi";
            $result = $koneksi->query($query);
            if ($result && $result->num_rows > 0) {
              $no = 1;
              while ($row = $result->fetch_assoc()) {
            ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $row['idPesanan']; ?></td>
                  <td>Rp. <?= number_format($row['total'], 0, ',', '.'); ?></td>
                  <td>Rp. <?= number_format($row['bayar'], 0, ',', '.'); ?></td>
                </tr>
            <?php
              }
            } else {
              echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada data transaksi.</td></tr>";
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
      document.querySelectorAll("tbody tr").forEach(function (row) {
        const idPesanan = row.children[1].textContent.toLowerCase();
        row.style.display = idPesanan.includes(keyword) ? "" : "none";
      });
    });

    function printTable() {
      const tableHTML = document.querySelector(".table").outerHTML;
      const currentDate = new Date().toLocaleDateString('id-ID');

      const strukHTML = `
        <html>
          <head>
            <title>Laporan Transaksi</title>
            <style>
              body {
                font-family: 'Poppins', sans-serif;
                font-size: 12px;
                margin: 0;
                padding: 20px;
              }
              .header {
                text-align: center;
                margin-bottom: 20px;
              }
              .header img {
                width: 60px;
              }
              h2, h5 {
                margin: 0;
              }
              table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
              }
              th, td {
                border: 1px solid #000;
                padding: 6px;
                font-size: 11px;
                text-align: center;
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
              <h5>Laporan Transaksi</h5>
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
