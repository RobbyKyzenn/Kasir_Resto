<?php
include '../koneksi.php'; 

// Ambil hanya pesanan yang belum dibayar
$query_pesanan = "SELECT pesanan.idPesanan, menu.namaMenu, menu.harga, pesanan.jumlah 
                  FROM pesanan 
                  JOIN menu ON pesanan.idMenu = menu.idMenu
                  LEFT JOIN transaksi ON pesanan.idPesanan = transaksi.idPesanan
                  WHERE transaksi.idPesanan IS NULL";
$result_pesanan = mysqli_query($koneksi, $query_pesanan);

$pesanan_data = [];
while($row = mysqli_fetch_assoc($result_pesanan)) {
    $totalHarga = $row['harga'] * $row['jumlah'];
    $pesanan_data[] = [
        'idPesanan' => $row['idPesanan'],
        'namaMenu' => $row['namaMenu'],
        'harga' => $row['harga'],
        'jumlah' => $row['jumlah'],
        'total' => $totalHarga
    ];
}

if(isset($_POST['submit'])) {
    $idPesanan = $_POST['idPesanan'];
    $total = $_POST['total'];
    $bayar = $_POST['bayar'];

    $query = "INSERT INTO transaksi (idPesanan, total, bayar) VALUES ('$idPesanan', '$total', '$bayar')";
    $result = mysqli_query($koneksi, $query);

    if($result) {
        header("Location: kasir.php");
        exit;
    } else {
        echo "Gagal menyimpan data transaksi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Transaksi - ROBBYRESTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #3f87a6, #ebf8e1, #f69d3c);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            max-width: 600px;
            width: 100%;
            padding: 20px;
        }

        .card {
            backdrop-filter: blur(12px);
            background-color: rgba(255, 255, 255, 0.75);
            border-radius: 15px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.4);
        }

        h4 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-floating label {
            font-size: 14px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }

        .btn-primary, .btn-secondary {
            border-radius: 25px;
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3f87a6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #326b89;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4>🧾 Tambah Transaksi</h4>
        <form method="POST" onsubmit="return validateForm()">
            <!-- Pilihan Pesanan -->
            <div class="form-floating mb-3">
                <select class="form-select" id="idPesanan" name="idPesanan" onchange="updateHarga()" required>
                    <option value="">-- Pilih Pesanan (Belum Bayar) --</option>
                    <?php foreach($pesanan_data as $p): ?>
                        <option value="<?= $p['idPesanan']; ?>"
                                data-nama="<?= $p['namaMenu']; ?>"
                                data-total="<?= $p['total']; ?>">
                            <?= $p['idPesanan']; ?> - <?= $p['namaMenu']; ?> (<?= $p['jumlah']; ?>x @Rp<?= number_format($p['harga'], 0, ',', '.') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="idPesanan">ID Pesanan</label>
            </div>

            <!-- Jenis Makanan -->
            <div class="mb-3">
                <label for="jenisMakanan" class="form-label">Jenis Makanan</label>
                <input type="text" class="form-control" id="jenisMakanan" disabled>
            </div>

            <!-- Total Harga -->
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="total" name="total" readonly>
                <label for="total">Total Harga</label>
            </div>

            <!-- Bayar -->
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="bayar" name="bayar" placeholder="Masukkan Uang Bayar" required oninput="hitungKembalian()">
                <label for="bayar">Bayar</label>
            </div>

            <!-- Kembalian -->
            <div class="mb-3">
                <label for="kembalian" class="form-label">Kembalian</label>
                <input type="text" class="form-control" id="kembalian" disabled>
            </div>

            <!-- Tombol -->
            <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Transaksi</button>
            <a href="kasir.php" class="btn btn-secondary mt-3">⬅️ Kembali ke Kasir</a>
        </form>
    </div>
</div>

<script>
    function updateHarga() {
        const select = document.getElementById('idPesanan');
        const selectedOption = select.options[select.selectedIndex];

        const namaMakanan = selectedOption.getAttribute('data-nama');
        const total = selectedOption.getAttribute('data-total');

        document.getElementById('jenisMakanan').value = namaMakanan || '';
        document.getElementById('total').value = total || '';
        hitungKembalian();
    }

    function hitungKembalian() {
        const total = parseInt(document.getElementById('total').value) || 0;
        const bayar = parseInt(document.getElementById('bayar').value) || 0;

        const kembalian = bayar - total;
        document.getElementById('kembalian').value = kembalian > 0 ? `Rp ${kembalian.toLocaleString('id-ID')}` : 'Rp 0';
    }

    function validateForm() {
        const idPesanan = document.getElementById('idPesanan').value;
        const bayar = document.getElementById('bayar').value;

        if (!idPesanan || !bayar) {
            alert("Silakan lengkapi semua field.");
            return false;
        }
        return true;
    }
</script>

</body>
</html>