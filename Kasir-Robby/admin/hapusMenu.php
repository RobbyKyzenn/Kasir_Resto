<?php
// Selalu mulai session di awal jika ingin menggunakan notifikasi session
session_start();
include '../koneksi.php'; 

// Periksa apakah idMenu ada dan merupakan angka
if (isset($_GET['idMenu']) && is_numeric($_GET['idMenu'])) {

    $idMenu = $_GET['idMenu'];
    
    // 1. Ambil nama file gambar sebelum data dihapus dari database
    // Gunakan prepared statement untuk keamanan
    $stmt_select = $koneksi->prepare("SELECT gambar, namaMenu FROM menu WHERE idMenu = ?");
    $stmt_select->bind_param("i", $idMenu);
    $stmt_select->execute();
    $result_select = $stmt_select->get_result();

    if ($result_select->num_rows > 0) {
        $row = $result_select->fetch_assoc();
        $gambar = $row['gambar'];
        $namaMenu = $row['namaMenu']; // Untuk notifikasi

        // 2. Hapus data dari database menggunakan prepared statement
        $stmt_delete = $koneksi->prepare("DELETE FROM menu WHERE idMenu = ?");
        $stmt_delete->bind_param("i", $idMenu);
        
        if ($stmt_delete->execute()) {
            // 3. Jika data di database berhasil dihapus, hapus juga file gambarnya dari folder
            if (!empty($gambar) && file_exists("../Menu/" . $gambar)) {
                unlink("../Menu/" . $gambar);
            }
            
            // Simpan pesan sukses di session untuk ditampilkan di halaman admin
            $_SESSION['message'] = "Menu '" . htmlspecialchars($namaMenu) . "' telah berhasil dihapus.";
            $_SESSION['message_type'] = "success";

        } else {
            // Simpan pesan gagal di session
            $_SESSION['message'] = "Error: Gagal menghapus data dari database.";
            $_SESSION['message_type'] = "danger";
        }
        $stmt_delete->close();

    } else {
        $_SESSION['message'] = "Error: Data menu dengan ID tersebut tidak ditemukan.";
        $_SESSION['message_type'] = "danger";
    }
    $stmt_select->close();

} else {
    // Jika idMenu tidak valid, kirim pesan error
    $_SESSION['message'] = "Error: ID Menu tidak valid.";
    $_SESSION['message_type'] = "danger";
}

$koneksi->close();

// Selalu redirect kembali ke halaman admin setelah proses selesai
header("Location: admin.php");
exit;
?>