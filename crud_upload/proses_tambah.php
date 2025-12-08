<?php
include 'koneksi.php';

// Buat tabel `absensi` otomatis jika belum ada (sekali jalan, gak error lagi)
$create_table = "
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mahasiswa VARCHAR(255) NOT NULL,
    npm VARCHAR(50) NOT NULL,
    kelas VARCHAR(100) NOT NULL,
    status_kehadiran ENUM('Hadir','Sakit','Izin','Alpa') NOT NULL,
    bukti_foto VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$koneksi->query($create_table);

// Ambil data dari form
$nama_mahasiswa   = $_POST['nama_mahasiswa'] ?? '';
$npm              = $_POST['npm'] ?? '';
$kelas            = $_POST['kelas'] ?? '';
$status_kehadiran = $_POST['status_kehadiran'] ?? '';
$gambar           = $_FILES['bukti_foto']['name'] ?? '';

// Validasi
if (empty($nama_mahasiswa) || empty($npm) || empty($kelas) || empty($status_kehadiran)) {
    echo "<script>alert('Semua field wajib diisi!');window.location='tambah.php';</script>";
    exit;
}

if (empty($gambar)) {
    echo "<script>alert('Foto bukti kehadiran wajib diupload!');window.location='tambah.php';</script>";
    exit;
}

// Proses upload gambar
$ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
$x = explode('.', $gambar);
$ekstensi = strtolower(end($x));
$file_tmp = $_FILES['bukti_foto']['tmp_name'];

if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {
    echo "<script>alert('Ekstensi gambar salah. Hanya png, jpg, jpeg yang diizinkan.');window.location='tambah.php';</script>";
    exit;
}

$nama_gambar_baru = rand(1, 999) . '-' . date('YmdHis') . '.' . $ekstensi;

if (!move_uploaded_file($file_tmp, 'gambar/' . $nama_gambar_baru)) {
    echo "<script>alert('Gagal mengupload file.');window.location='tambah.php';</script>";
    exit;
}

// ✅ INSERT ke tabel `absensi` (bukan `produk`)
$query = "INSERT INTO absensi (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto) VALUES (?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("sssss", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $nama_gambar_baru);

if ($stmt->execute()) {
    echo "<script>alert('Absensi berhasil ditambah.');window.location='index.php';</script>";
} else {
    die("Gagal simpan data: " . $stmt->error);
}
?>