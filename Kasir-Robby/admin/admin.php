<?php
// Selalu mulai session di bagian paling atas untuk bisa membaca notifikasi
session_start();
include '../koneksi.php';

// Cek apakah ada pesan notifikasi di session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'success';

    // Hapus session setelah ditampilkan agar tidak muncul lagi saat refresh
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
} else {
    $message = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin - ROBBYRESTO</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-glow: #00A9FF; --secondary-glow: #A634FF; --bg-dark: #0F172A;
            --surface-color: rgba(30, 41, 59, 0.6); --border-color: rgba(129, 140, 153, 0.2);
            --text-primary: #F1F5F9; --text-secondary: #94A3B8; --shadow-light: 0 0 15px rgba(0, 169, 255, 0.1);
        }
        @keyframes animated-gradient { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes text-shine { to { background-position: 200% center; } }
        @keyframes typing { from { width: 0 } to { width: 100% } }
        @keyframes blink-caret { from, to { border-color: transparent } 50% { border-color: var(--primary-glow); } }
        html, body { height: 100%; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-dark); color: var(--text-primary); overflow: hidden; }
        .background-animation { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; background: linear-gradient(135deg, var(--bg-dark), #1E293B, var(--bg-dark)); background-size: 400% 400%; animation: animated-gradient 25s ease infinite; }
        .sidebar { width: 260px; min-height: 100vh; background: var(--surface-color); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-right: 1px solid var(--border-color); padding: 2rem 1rem; position: fixed; animation: fadeInUp 0.5s ease-out; z-index: 100; }
        .sidebar .brand-logo { text-align: center; margin-bottom: 2rem; animation: fadeInUp 0.6s ease-out; }
        .sidebar .brand-logo h5 { display: inline-block; }
        .typewriter { display: inline-block; overflow: hidden; border-right: .15em solid var(--primary-glow); white-space: nowrap; margin: 0 auto; letter-spacing: .1em; font-weight: 700; font-size: 1.5rem; color: var(--primary-glow); text-shadow: 0 0 10px rgba(0, 169, 255, 0.7); animation: typing 2s steps(10, end) forwards, blink-caret .75s step-end infinite; }
        .sidebar .nav-link { display: flex; align-items: center; padding: 0.8rem 1rem; border-radius: 0.5rem; font-weight: 500; color: var(--text-secondary); margin-bottom: 0.5rem; border: 1px solid transparent; transition: all 0.3s ease; }
        .sidebar .nav-link i { font-size: 1.2rem; margin-right: 1rem; transition: all 0.3s ease; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: var(--text-primary); background-color: rgba(0, 169, 255, 0.1); border-color: rgba(0, 169, 255, 0.3); box-shadow: 0 0 15px rgba(0, 169, 255, 0.2); }
        .sidebar .nav-link:hover i, .sidebar .nav-link.active i { transform: scale(1.1); color: var(--primary-glow); }
        #content-wrapper { margin-left: 260px; padding: 2rem; width: calc(100% - 260px); height: 100vh; display: flex; flex-direction: column; }
        .card-glass { background: var(--surface-color); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--border-color); border-radius: 1rem; padding: 2rem; box-shadow: var(--shadow-light); animation: fadeInUp 0.8s ease-out; flex-grow: 1; display: flex; flex-direction: column; overflow: hidden; }
        .table-responsive { overflow-y: auto; height: 100%; }
        .content-header { animation: fadeInUp 0.7s ease-out; flex-shrink: 0; }
        .text-animated-gradient { font-weight: 700; font-size: 2rem; background: linear-gradient(to right, var(--primary-glow) 20%, var(--secondary-glow) 40%, var(--secondary-glow) 60%, var(--primary-glow) 80%); background-size: 200% auto; color: #000; background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: text-shine 4s linear infinite; }
        .table { --bs-table-bg: transparent; --bs-table-border-color: var(--border-color); --bs-table-color: var(--text-primary); --bs-table-hover-color: var(--text-primary); }
        .table thead th { color: var(--text-primary); border-bottom-width: 1px; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; position: sticky; top: 0; background: rgba(30, 41, 59, 0.8); backdrop-filter: blur(5px); }
        .table tbody tr { transition: all 0.3s ease; position: relative; }
        .table tbody tr:hover { background-color: rgba(30, 41, 59, 0.8); transform: scale(1.015); box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 10; }
        .table img { width: 55px; height: 55px; object-fit: cover; border-radius: 0.5rem; border: 2px solid var(--border-color); padding: 2px; transition: transform 0.3s ease; }
        .table tbody tr:hover img { transform: scale(1.2); }
        .btn { border-radius: 0.5rem; font-weight: 600; padding: 0.6rem 1.2rem; transition: all 0.3s ease; border: 1px solid transparent; }
        .btn-primary { background-color: var(--primary-glow); border-color: var(--primary-glow); color: #000; box-shadow: 0 0 10px rgba(0, 169, 255, 0.4); }
        .btn-primary:hover { background-color: #33BFFF; border-color: #33BFFF; box-shadow: 0 0 20px rgba(0, 169, 255, 0.6); transform: translateY(-2px); }
        .btn-danger { background-color: #FF4D4D; border-color: #FF4D4D; box-shadow: 0 0 10px rgba(255, 77, 77, 0.4); }
        .btn-danger:hover { background-color: #FF6666; border-color: #FF6666; box-shadow: 0 0 20px rgba(255, 77, 77, 0.6); transform: translateY(-2px); }
        .btn-warning { background-color: #FFC107; border-color: #FFC107; box-shadow: 0 0 10px rgba(255, 193, 7, 0.4); color: #1E293B;}
        .btn-warning:hover { background-color: #FFCA2C; border-color: #FFCA2C; box-shadow: 0 0 20px rgba(255, 193, 7, 0.6); transform: translateY(-2px); }
        .form-control { background-color: rgba(30, 41, 59, 0.8); border-color: var(--border-color); border-radius: 0.5rem; color: var(--text-primary); padding: 0.75rem 1rem; }
        .form-control::placeholder { color: var(--text-secondary); }
        .form-control:focus { background-color: #1E293B; border-color: var(--primary-glow); box-shadow: 0 0 15px rgba(0, 169, 255, 0.3); color: var(--text-primary); }
        .modal-content { background: var(--surface-color); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--border-color); border-radius: 1rem; color: var(--text-primary); }
        .modal-header, .modal-footer { border-color: var(--border-color); }
        .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        .modal.fade .modal-dialog { transform: scale(0.9); opacity: 0; transition: all 0.3s ease-out; }
        .modal.fade.show .modal-dialog { transform: scale(1); opacity: 1; }
        
        /* Gaya untuk Notifikasi */
        .alert-success { background-color: rgba(16, 185, 129, 0.2); border-color: rgba(16, 185, 129, 0.4); color: #A7F3D0; }
        .alert-danger { background-color: rgba(239, 68, 68, 0.2); border-color: rgba(239, 68, 68, 0.4); color: #FECACA; }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="d-flex">
        <div class="sidebar d-flex flex-column">
            <div class="brand-logo">
                <img src="../images/logo.png" alt="Logo" width="50" class="me-2"/>
                <h5><span class="typewriter">ROBBYRESTO</span></h5>
            </div>
            <nav class="nav flex-column">
                <a href="admin.php" class="nav-link active">
                    <i class="bi bi-grid-fill"></i> Data Menu
                </a>
                <a href="meja.php" class="nav-link">
                    <i class="bi bi-tablet-landscape-fill"></i> Data Meja
                </a>
            </nav>
        </div>

        <main id="content-wrapper">
            <header class="content-header d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="text-animated-gradient">Manajemen Menu</h1>
                    <p class="text-secondary mb-0">Atur dan kelola menu restoran Anda di sini.</p>
                </div>
                <a href="../index.php" class="btn btn-danger">
                    <i class="bi bi-box-arrow-left me-2"></i>Log Out
                </a>
            </header>

            <div class="card-glass">
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert" style="animation: fadeInUp 0.5s ease-out;">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4" style="flex-shrink: 0;">
                    <a href="tambahMenu.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle-dotted me-2"></i>Tambah Menu Baru
                    </a>
                    <div class="w-50">
                        <input type="text" class="form-control" id="searchInput" placeholder="Ketik untuk mencari menu..." />
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Gambar</th>
                                <th>Nama Menu</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM menu ORDER BY idMenu DESC";
                            $result = $koneksi->query($query);
                            if ($result && $result->num_rows > 0) {
                                $no = 1;
                                while ($row = $result->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <?php if (!empty($row['gambar'])) : ?>
                                                <img src="../Menu/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['namaMenu']); ?>" />
                                            <?php else : ?>
                                                <img src="https://via.placeholder.com/55/1E293B/94A3B8?text=N/A" alt="Tidak ada gambar" />
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['namaMenu']); ?></td>
                                        <td>Rp. <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="editMenu.php?idMenu=<?= $row['idMenu']; ?>" class="btn btn-warning btn-sm" title="Edit Menu">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['idMenu']; ?>" title="Hapus Menu">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="hapusModal<?= $row['idMenu']; ?>" tabindex="-1" aria-labelledby="hapusModalLabel<?= $row['idMenu']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="hapusModalLabel<?= $row['idMenu']; ?>">
                                                        <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Konfirmasi Penghapusan
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Anda akan menghapus menu <strong><?= htmlspecialchars($row['namaMenu']); ?></strong> secara permanen. Apakah Anda yakin?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <a href="hapusMenu.php?idMenu=<?= $row['idMenu']; ?>" class="btn btn-danger">Ya, Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted p-5'>Data menu masih kosong. Silakan tambahkan menu baru.</td></tr>";
                            }
                            $koneksi->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            const keyword = this.value.toLowerCase().trim();
            document.querySelectorAll("tbody tr").forEach(row => {
                if (row.children.length > 1) { 
                    const namaMenu = row.children[2].textContent.toLowerCase();
                    row.style.display = namaMenu.includes(keyword) ? "" : "none";
                }
            });
        });
    </script>
</body>
</html>