<?php
include 'koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid.');window.location='index.php';</script>";
    exit;
}
$id = (int)$_GET['id'];

// LANGKAH 1: Ambil nama file gambar dari database
$query_pilih = "SELECT bukti_foto FROM absensi WHERE id = ?";
$stmt_pilih = $koneksi->prepare($query_pilih);
$stmt_pilih->bind_param("i", $id);
$stmt_pilih->execute();
$result_pilih = $stmt_pilih->get_result();
$data = $result_pilih->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan.');window.location='index.php';</script>";
    exit;
}

// Hapus file gambar jika ada
$nama_gambar = $data['bukti_foto'] ?? '';
if (!empty($nama_gambar) && file_exists("gambar/" . $nama_gambar)) {
    unlink("gambar/" . $nama_gambar);
}

$stmt_pilih->close();

// LANGKAH 2: Hapus data dari database
$query_hapus = "DELETE FROM absensi WHERE id = ?";
$stmt_hapus = $koneksi->prepare($query_hapus);
$stmt_hapus->bind_param("i", $id);

if ($stmt_hapus->execute()) {
    echo "<script>alert('Data berhasil dihapus.');window.location='index.php';</script>";
} else {
    die("Gagal menghapus data: " . $stmt_hapus->error);
}

$stmt_hapus->close();
?>