<?php
include 'koneksi.php';

// Ambil data dari POST
$id               = $_POST['id'] ?? 0;
$nama_mahasiswa   = $_POST['nama_mahasiswa'] ?? '';
$npm              = $_POST['npm'] ?? '';
$kelas            = $_POST['kelas'] ?? '';
$status_kehadiran = $_POST['status_kehadiran'] ?? '';

// Validasi ID
if (!is_numeric($id) || $id <= 0) {
    echo "<script>alert('ID tidak valid.');window.location='index.php';</script>";
    exit;
}

// Cek apakah ada file upload
$gambar = $_FILES['bukti_foto']['name'] ?? '';

// KONDISI 1: Jika user mengganti gambar
if ($gambar != "") {
    $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name']; // ✅ FIX: ganti 'gambar_produk' → 'bukti_foto'

    if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {
        echo "<script>alert('Ekstensi gambar salah. Hanya png, jpg, jpeg yang diizinkan.');window.location='index.php';</script>";
        exit;
    }

    // Generate nama file baru
    $angka_acak = rand(1, 999);
    $nama_gambar_baru = $angka_acak . '-' . date('YmdHis') . '.' . $ekstensi;

    // Upload file
    if (!move_uploaded_file($file_tmp, 'gambar/' . $nama_gambar_baru)) {
        echo "<script>alert('Gagal upload gambar.');window.location='index.php';</script>";
        exit;
    }

    // Ambil nama gambar lama untuk dihapus (opsional)
    $stmt_old = $koneksi->prepare("SELECT bukti_foto FROM absensi WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    $row_old = $result_old->fetch_assoc();
    $old_photo = $row_old['bukti_foto'] ?? '';

    // Update ke database
    $query = "UPDATE absensi SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ? WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("sssssi", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $nama_gambar_baru, $id);

    if ($stmt->execute()) {
        // Hapus foto lama jika ada
        if (!empty($old_photo) && file_exists('gambar/' . $old_photo)) {
            unlink('gambar/' . $old_photo);
        }
        echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
    } else {
        die("Gagal update: " . $stmt->error);
    }

    $stmt->close();
} 
// KONDISI 2: Jika user TIDAK mengganti gambar
else {
    $query = "UPDATE absensi SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ? WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssssi", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
    } else {
        die("Gagal update: " . $stmt->error);
    }

    $stmt->close();
}
?>