<?php
include 'koneksi.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid.');window.location='index.php';</script>";
    exit;
}
$id = (int)$_GET['id'];

// ✅ Query benar: SELECT dari tabel `absensi`, WHERE `id` = ?
$query = "SELECT * FROM absensi WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id); // ✅ 'i' untuk integer ID
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan.');window.location='index.php';</script>";
    exit;
}
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Absensi - <?php echo htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 20px auto; padding: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin: 5px 0 15px; }
        img { max-width: 150px; margin-top: 5px; }
        
        
    </style>
</head>
<body>
    <h1>✏️ Edit Absensi</h1>
    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <!-- ✅ Hidden input ID, bukan nama_mahasiswa -->
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" required>

        <label>NPM</label>
        <input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" required>

        <label>Kelas</label>
        <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required>

        <label>Status Kehadiran</label>
        <select name="status_kehadiran" required>
            <option value="Hadir" <?php echo $data['status_kehadiran'] == 'Hadir' ? 'selected' : ''; ?>>Hadir</option>
            <option value="Sakit" <?php echo $data['status_kehadiran'] == 'Sakit' ? 'selected' : ''; ?>>Sakit</option>
            <option value="Izin" <?php echo $data['status_kehadiran'] == 'Izin' ? 'selected' : ''; ?>>Izin</option>
            <option value="Alpa" <?php echo $data['status_kehadiran'] == 'Alpa' ? 'selected' : ''; ?>>Alpa</option>
        </select>

        <label>Ganti Bukti Foto (opsional)</label>
        <input type="file" name="bukti_foto" accept="image/*">
        <?php if (!empty($data['bukti_foto']) && file_exists('gambar/' . $data['bukti_foto'])): ?>
            <p>Foto saat ini:<br>
               <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" alt="Bukti kehadiran">
            </p>
        <?php endif; ?>

        <button type="submit">💾 Simpan Perubahan</button>
    </form>
    <p><a href="index.php">&laquo; Kembali ke Daftar</a></p>
</body>
</html>