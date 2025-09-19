        <?php
include '../koneksi.php'; 

if (isset($_POST['submit'])) {
    $kodeMeja = $_POST['kodeMeja'];
    $keterangan = $_POST['keterangan'];

    if (empty($kodeMeja) || empty($keterangan)) {
        echo "<script>alert('Kode Meja dan Status tidak boleh kosong');</script>";
    } else {
        $query = "INSERT INTO meja (kodeMeja, keterangan) VALUES ('$kodeMeja', '$keterangan')";
        $result = $koneksi->query($query);

        if ($result) {
            header("Location: meja.php");
            exit;
        } else {
            echo "Gagal menyimpan data meja.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Meja - ROBBYRESTO</title>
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

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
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
        <h4>🍽️ Tambah Meja</h4>
        <form method="POST" onsubmit="return validateForm()">
            <!-- Kode Meja -->
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="kodeMeja" name="kodeMeja" placeholder="Kode Meja" required>
                <label for="kodeMeja">Kode Meja</label>
            </div>

            <!-- Keterangan (Dropdown) -->
            <div class="form-floating mb-3">
                <select class="form-select" id="keterangan" name="keterangan" required>
                    <option value="" disabled selected>-- Pilih Status Meja --</option>
                    <option value="Meja Kosong">Meja Kosong</option>
                    <option value="Meja Penuh">Meja Penuh</option>
                </select>
                <label for="keterangan">Status Meja</label>
            </div>

            <!-- Tombol -->
            <button type="submit" name="submit" class="btn btn-primary">💾 Simpan Meja</button>
            <a href="meja.php" class="btn btn-secondary mt-3">⬅️ Kembali</a>
        </form>
    </div>
</div>

<script>
    function validateForm() {
        const kodeMeja = document.getElementById("kodeMeja").value.trim();
        const keterangan = document.getElementById("keterangan").value.trim();

        if (kodeMeja === "" || keterangan === "") {
            alert("Kode Meja dan Keterangan tidak boleh kosong");
            return false;
        }
        return true;
    }
</script>

</body>
</html>
