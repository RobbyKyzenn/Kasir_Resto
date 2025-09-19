<?php
include '../koneksi.php';

// Inisialisasi variabel pesan
$message = '';
$message_type = ''; // 'success' or 'danger'

if (isset($_POST['submit'])) {
    // Gunakan htmlspecialchars untuk keamanan dasar
    $namaMenu = htmlspecialchars($_POST['namaMenu']);
    $harga = htmlspecialchars($_POST['harga']);
    
    // Validasi input server-side
    if (empty($namaMenu) || empty($harga) || empty($_FILES['gambar']['name'])) {
        $message = 'Error: Semua kolom wajib diisi.';
        $message_type = 'danger';
    } else if (!is_numeric($harga) || $harga < 0) {
        $message = 'Error: Harga harus berupa angka yang valid.';
        $message_type = 'danger';
    } else {
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $folder = "../Menu/";

        // Buat folder jika belum ada
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $pathTujuan = $folder . basename($gambar);
        if (move_uploaded_file($tmp_name, $pathTujuan)) {
            
            // Gunakan prepared statements untuk mencegah SQL Injection
            $stmt = $koneksi->prepare("INSERT INTO menu (namaMenu, harga, gambar) VALUES (?, ?, ?)");
            $stmt->bind_param("sis", $namaMenu, $harga, $gambar);

            if ($stmt->execute()) {
                // Set pesan sukses dalam session dan redirect
                session_start();
                $_SESSION['message'] = "Menu '". $namaMenu ."' berhasil ditambahkan!";
                header("Location: admin.php");
                exit;
            } else {
                $message = "Gagal menyimpan data ke database: " . $stmt->error;
                $message_type = 'danger';
            }
            $stmt->close();
        } else {
            $message = "Gagal mengunggah file gambar.";
            $message_type = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambah Menu - ROBBYRESTO</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-glow: #00A9FF; /* Cyan Terang */
            --secondary-glow: #A634FF; /* Ungu Cerah */
            --bg-dark: #0F172A; /* Biru Sangat Tua / Navy */
            --surface-color: rgba(30, 41, 59, 0.6); /* Warna kaca */
            --border-color: rgba(129, 140, 153, 0.2);
            --text-primary: #F1F5F9; /* Putih keabuan */
            --text-secondary: #94A3B8; /* Abu-abu terang */
        }

        @keyframes animated-gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes text-shine {
            to { background-position: 200% center; }
        }
        
        /* Animasi background baru */
        @keyframes aurora-gradient {
            0% { background-position: 0% 50%; }
            25% { background-position: 50% 75%; }
            50% { background-position: 100% 50%; }
            75% { background-position: 50% 25%; }
            100% { background-position: 0% 50%; }
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem;
            /* Hapus background-animation dari body, pindahkan ke div terpisah */
        }

        .background-animation {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            /* Ganti dengan animasi aurora */
            background: linear-gradient(135deg,
                #1e3a8a, /* Darker Blue */
                #0c4a6e, /* Even Darker Blue */
                var(--bg-dark), /* Main dark background */
                #4c1d95, /* Deep Purple */
                #6d28d9  /* Brighter Purple */
            );
            background-size: 400% 400%;
            animation: aurora-gradient 30s ease infinite; /* Animasi lebih lambat */
        }

        .form-container-glass {
            width: 100%;
            max-width: 500px;
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .text-animated-gradient {
            font-weight: 700;
            font-size: 2rem;
            background: linear-gradient(to right, var(--primary-glow) 20%, var(--secondary-glow) 40%, var(--secondary-glow) 60%, var(--primary-glow) 80%);
            background-size: 200% auto;
            color: #000;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: text-shine 4s linear infinite;
        }

        .form-label {
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            background-color: rgba(15, 23, 42, 0.5);
            border-color: var(--border-color);
            border-radius: 0.5rem;
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .form-control::placeholder { color: var(--text-secondary); opacity: 0.6; }
        .form-control:focus {
            background-color: #1E293B;
            border-color: var(--primary-glow);
            box-shadow: 0 0 15px rgba(0, 169, 255, 0.3);
            color: var(--text-primary);
        }

        input[type="file"]::file-selector-button {
            background-color: rgba(0, 169, 255, 0.1);
            border: 1px solid rgba(0, 169, 255, 0.3);
            color: var(--primary-glow);
            padding: 0.5rem 1rem; border-radius: 0.375rem;
            cursor: pointer; transition: all 0.3s ease;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: rgba(0, 169, 255, 0.2);
            box-shadow: 0 0 10px rgba(0, 169, 255, 0.2);
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-primary { 
            background-color: var(--primary-glow);
            color: #000;
            box-shadow: 0 0 10px rgba(0, 169, 255, 0.4);
        }
        .btn-primary:hover { 
            background-color: #33BFFF;
            box-shadow: 0 0 20px rgba(0, 169, 255, 0.6);
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: rgba(148, 163, 184, 0.1);
            color: var(--text-secondary);
        }
        .btn-secondary:hover {
            background-color: rgba(148, 163, 184, 0.2);
            color: var(--text-primary);
        }

    </style>
</head>

<body>
    <div class="background-animation"></div>
    <div class="form-container-glass">
        <div class="form-header">
            <h1 class="text-animated-gradient">Tambah Menu Baru</h1>
            <p class="text-secondary">Isi detail menu pada form di bawah ini.</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-danger" role="alert">
                <?= $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="namaMenu" class="form-label">Nama Menu</label>
                <input type="text" class="form-control" id="namaMenu" name="namaMenu" placeholder="Contoh: Ayam Bakar Madu" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #1E293B; border-color: var(--border-color); color: var(--text-secondary);">Rp</span>
                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: 25000" required>
                </div>
            </div>
            <div class="mb-4">
                <label for="gambar" class="form-label">Gambar Menu</label>
                <input type="file" class="form-control" id="gambar" name="gambar" required accept="image/png, image/jpeg, image/jpg, image/webp">
            </div>
            <div class="d-grid gap-2 mt-4">
                <button type="submit" name="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle-fill me-2"></i>Simpan Menu
                </button>
                <a href="admin.php" class="btn btn-secondary text-center">Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>