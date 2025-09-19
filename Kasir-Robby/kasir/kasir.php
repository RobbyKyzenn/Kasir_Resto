<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROBBYRESTO - Kasir</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- SweetAlert2 + Animate.css -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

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

        .btn-sm {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .btn-success:hover {
            background-color: #27ae60;
        }

        .btn-warning:hover {
            background-color: #f39c12;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .badge {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 10px;
        }

        .search-bar {
            border-radius: 10px;
            padding: 10px;
        }

        footer {
            font-size: 14px;
            color: #777;
        }

        .btn i {
            transition: transform 0.2s ease;
        }

        .btn:hover i {
            transform: scale(1.2);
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
            <a href="kasir.php" class="nav-link btn btn-outline-primary mb-2 active">Entri Transaksi</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar bg-white mb-4 py-3 px-4">
            <div class="container-fluid">
                <span class="fs-5 fw-semibold">Halaman Kasir</span>
                <a href="../index.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Log Out</a>
            </div>
        </nav>

        <!-- Data Transaksi -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title">Data Transaksi</h5>
                    <a href="tambahTransaksi.php" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Transaksi</a>
                </div>

                <!-- Search Box -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control search-bar" id="searchInput" placeholder="Cari berdasarkan ID Pesanan...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Pesanan</th>
                                <th>Pesanan</th>
                                <th>Harga</th>
                                <th>Dibayar</th>
                                <th>Kembalian</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
<?php
$query = "SELECT t.*, p.idMenu, p.jumlah, m.namaMenu, m.harga 
          FROM transaksi t
          JOIN pesanan p ON t.idPesanan = p.idPesanan
          JOIN menu m ON p.idMenu = m.idMenu";

$result = $koneksi->query($query);

$transaksiData = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $idPesanan = $row['idPesanan'];
        if (!isset($transaksiData[$idPesanan])) {
            $transaksiData[$idPesanan] = [
                'idTransaksi' => $row['idTransaksi'],
                'bayar' => $row['bayar'],
                'items' => [],
            ];
        }
        $transaksiData[$idPesanan]['items'][] = [
            'namaMenu' => $row['namaMenu'],
            'jumlah' => $row['jumlah'],
            'harga' => $row['harga']
        ];
    }

    $no = 1;
    foreach ($transaksiData as $idPesanan => $data) {
        $items = $data['items'];
        $totalHarga = 0;
        $daftarMenu = '';

        foreach ($items as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
            $daftarMenu .= $item['namaMenu'] . ' (' . $item['jumlah'] . 'x)<br>';
        }

        $kembalian = $data['bayar'] - $totalHarga;
        $status = $data['bayar'] >= $totalHarga ? 'Sudah Bayar' : 'Belum Bayar';
        $jsonItems = htmlspecialchars(json_encode($items), ENT_QUOTES, 'UTF-8');
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $idPesanan; ?></td>
            <td><?= $daftarMenu; ?></td>
            <td>Rp <?= number_format($totalHarga, 0, ',', '.'); ?></td>
            <td>Rp <?= number_format($data['bayar'], 0, ',', '.'); ?></td>
            <td>Rp <?= number_format(max($kembalian, 0), 0, ',', '.'); ?></td>
            <td>
                <span class="badge <?= $status == 'Sudah Bayar' ? 'bg-success' : 'bg-danger'; ?>">
                    <?= $status; ?>
                </span>
            </td>
            <td>
                <a href="editTransaksi.php?idTransaksi=<?= $data['idTransaksi']; ?>" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <button class="btn btn-secondary btn-sm" onclick="printStruk('<?= $idPesanan; ?>', JSON.parse('<?= $jsonItems; ?>'), <?= $totalHarga; ?>, <?= $data['bayar']; ?>)">
                    <i class="bi bi-printer"></i>
                </button>
                <button class="btn btn-danger btn-sm" onclick="hapusTransaksi(<?= $data['idTransaksi']; ?>)">
                    <i class="bi bi-trash"></i>
                </button>

            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='8' class='text-center'>Tidak ada data transaksi tersedia.</td></tr>";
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
                <p class="mb-1">&copy; 2025 ROBBYRESTO. All rights reserved.</p>
                <small>Created by ROBBY FABIAN</small>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function () {
            var input = this.value.toLowerCase();
            document.querySelectorAll("tbody tr").forEach(function (row) {
                var id = row.children[1].textContent.toLowerCase();
                row.style.display = id.includes(input) ? "" : "none";
            });
        });

        function printStruk(idPesanan, items, total, bayar) {
            let daftarPesanan = "";
            items.forEach(item => {
                daftarPesanan += `
                    <tr>
                        <td style="text-align:left;">${item.namaMenu}</td>
                        <td>${item.jumlah}</td>
                        <td>Rp ${Number(item.harga).toLocaleString('id-ID')}</td>
                        <td>Rp ${Number(item.harga * item.jumlah).toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });

            const kembalian = bayar - total;

            const struk = `
            <html>
            <head>
                <title>Struk Transaksi</title>
                <style>
                    body {
                        font-family: 'Courier New', monospace;
                        font-size: 13px;
                        padding: 20px;
                        margin: 0;
                        background: #fff;
                    }

                    .struk {
                        width: 280px;
                        margin: auto;
                        border: 1px dashed #000;
                        padding: 15px;
                    }

                    .logo {
                        text-align: center;
                        margin-bottom: 10px;
                    }

                    .logo img {
                        width: 60px;
                        height: auto;
                        margin-bottom: 5px;
                    }

                    .struk h2 {
                        text-align: center;
                        margin: 0 0 5px;
                        font-size: 18px;
                    }

                    .struk p {
                        margin: 2px 0;
                        font-size: 11px;
                        text-align: center;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 10px;
                    }

                    th, td {
                        padding: 4px;
                        text-align: center;
                        border-bottom: 1px dashed #ccc;
                    }

                    .total-section {
                        margin-top: 10px;
                        font-weight: bold;
                        font-size: 13px;
                    }

                    .total-section div {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 2px;
                    }

                    .footer {
                        text-align: center;
                        font-size: 11px;
                        margin-top: 15px;
                        border-top: 1px dashed #000;
                        padding-top: 5px;
                    }
                </style>
            </head>
            <body>
                <div class="struk">
                    <div class="logo">
                        <img src="../images/logo.png" alt="Logo ROBBY RESTO">
                    </div>
                    <h2>ROBBY RESTO</h2>
                    <p>Jl. Makanan Enak No.99, Kuliner City</p>
                    <p>Telp: 0812-XXXX-XXXX</p>
                    <p>ID Pesanan: <strong>${idPesanan}</strong></p>

                    <table>
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${daftarPesanan}
                        </tbody>
                    </table>

                    <div class="total-section">
                        <div><span>Total</span><span>Rp ${Number(total).toLocaleString('id-ID')}</span></div>
                        <div><span>Dibayar</span><span>Rp ${Number(bayar).toLocaleString('id-ID')}</span></div>
                        <div><span>Kembalian</span><span>Rp ${Number(kembalian).toLocaleString('id-ID')}</span></div>
                    </div>

                    <div class="footer">
                        <p>Terima kasih atas kunjungannya!</p>
                        <p>~ ROBBY RESTO ~</p>
                    </div>
                </div>
            </body>
            </html>
            `;
            const printWindow = window.open('', '', 'width=300,height=600');
            printWindow.document.write(struk);
            printWindow.document.close();
            printWindow.print();
        }
        
    function hapusTransaksi(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data transaksi akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `hapusTransaksi.php?idTransaksi=${id}`;
            }
        });
    }

    </script>
</body>

</html>
