<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBBYRESTO - Cetak Laporan</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- Custom Style -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            padding-top: 1rem;
            position: fixed;
            width: 250px;
        }

        .content {
            margin-left: 250px;
            padding: 2rem;
        }

        .navbar {
            border-bottom: 1px solid #dee2e6;
        }

        .table thead {
            background-color: #f1f3f5;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .btn {
            border-radius: 6px;
        }

        footer {
            margin-top: 2rem;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column align-items-center">
        <a class="navbar-brand text-center mb-4" href="#">
            <img src="../images/logo.png" alt="Logo" width="60" class="mb-2">
            <h4 class="text-primary">ROBBYRESTO</h4>
        </a>
        <a href="kasir.php" class="btn btn-outline-primary w-75">Generate Laporan</a>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar bg-white mb-4 py-3 px-4">
            <div class="container-fluid">
                <span class="fs-5 fw-semibold">Halaman Kasir</span>
                <a href="kasir.php" class="btn btn-outline-danger"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </nav>

        <!-- Tabel Laporan -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title">Data Transaksi</h5>
                    <a href="#" onclick="printTable()" class="btn btn-outline-secondary">
                        <i class="bi bi-printer me-1"></i>Generate Laporan
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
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
                                    $query_idPesanan = "SELECT idPesanan FROM pesanan WHERE idPesanan = '" . $row['idPesanan'] . "'";
                                    $result_idPesanan = mysqli_query($koneksi, $query_idPesanan);
                                    $row_idPesanan = mysqli_fetch_assoc($result_idPesanan);
                                    $idPesanan = $row_idPesanan['idPesanan'];
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $idPesanan; ?></td>
                                        <td>Rp. <?= number_format($row['total'], 0, ',', '.'); ?></td>
                                        <td>Rp. <?= number_format($row['bayar'], 0, ',', '.'); ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center'>Tidak ada data yang tersedia</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-center">
            <div class="container">
                <p class="mb-1 mt-4">&copy; 2025 ROBBYRESTO. All rights reserved.</p>
                <small>Created by ROBBY FABIAN</small>
            </div>
        </footer>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function printTable() {
        var data = <?php
            // ambil ulang data transaksi sebagai JS array
            $query = "SELECT * FROM transaksi";
            $result = $koneksi->query($query);
            $data = [];

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $query_idPesanan = "SELECT idPesanan FROM pesanan WHERE idPesanan = '" . $row['idPesanan'] . "'";
                    $result_idPesanan = mysqli_query($koneksi, $query_idPesanan);
                    $row_idPesanan = mysqli_fetch_assoc($result_idPesanan);
                    $row['idPesanan'] = $row_idPesanan['idPesanan'];
                    $data[] = $row;
                }
            }

            echo json_encode($data);
        ?>;

        var struk = `
            <html>
            <head>
                <title>Struk Transaksi</title>
                <style>
                    body {
                        font-family: 'Courier New', monospace;
                        font-size: 14px;
                        padding: 20px;
                        white-space: pre-line;
                    }
                    .center {
                        text-align: center;
                    }
                    .line {
                        border-top: 1px dashed #000;
                        margin: 10px 0;
                    }
                </style>
            </head>
            <body>
                <div class="center">
                    ==============================<br>
                        ROBBYRESTO<br>
                    Laporan Transaksi<br>
                    ==============================<br>
                </div>
        `;

        data.forEach((row, index) => {
            struk += `No           : ${index + 1}\n`;
            struk += `ID Pesanan   : ${row.idPesanan}\n`;
            struk += `Total        : Rp. ${Number(row.total).toLocaleString('id-ID')}\n`;
            struk += `Bayar        : Rp. ${Number(row.bayar).toLocaleString('id-ID')}\n`;
            struk += `------------------------------\n`;
        });

        struk += `
            <div class="center">
                Terima kasih telah menggunakan<br>
                layanan kami. Semoga harimu menyenangkan!<br>
                ==============================
            </div>
            </body></html>
        `;

        var printWindow = window.open('', '', 'height=600,width=400');
        printWindow.document.write(struk);
        printWindow.document.close();
        printWindow.print();
    }
</script>

</body>

</html>
