<?php
include 'koneksi.php';

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID tidak valid.');window.location='index.php';</script>";
    exit;
}
$id = (int)$_GET['id'];

// Query ke tabel `absensi` (bukan produk!)
$query = "SELECT * FROM absensi WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id); // ✅ id = integer
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data absensi tidak ditemukan.');window.location='index.php';</script>";
    exit;
}
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Absensi - <?php echo htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f8f9fa; 
            padding: 20px; 
            margin: 0;

        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
        }
        .content {
            display: flex;
            gap: 30px;
        }
        .foto {
            flex: 1;
            text-align: center;
        }
        .foto img {
            width: 180px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .info {
            flex: 2;
        }

        .label {
            font-weight: bold;
            color: #495057;
            font-size: 0.9em;
        }
        .value {
            font-size: 1.2em;
            color: #212529;
        }
       

    </style>
</head>
<body>

<div class="container">
    <div class="left">
        <h1>📄 Detail Absensi Mahasiswa</h1><br>
    </div>

    <div class="content">
        <div class="foto">
            <?php if (!empty($data['bukti_foto']) && file_exists('gambar/' . $data['bukti_foto'])): ?>
                <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" 
                     alt="Bukti kehadiran <?php echo htmlspecialchars($data['nama_mahasiswa']); ?>">
            <?php else: ?>
                <div style="width:180px; height:180px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:8px; color:#666;">
                    — Tidak ada foto —
                </div>
            <?php endif; ?>
            <p><small>Bukti kehadiran</small></p>
        </div>

        <div class="info">
            <div class="info-item">
                <div class="label">Nama Mahasiswa</div>
                <div class="value"><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></div><br>
            </div>
            <div class="info-item">
                <div class="label">NPM</div>
                <div class="value"><?php echo htmlspecialchars($data['npm']); ?></div><br>
            </div>
            <div class="info-item">
                <div class="label">Kelas</div>
                <div class="value"><?php echo htmlspecialchars($data['kelas']); ?></div><br>
            </div>
            <div class="info-item">
                <div class="label">Status Kehadiran</div>
                <div class="value">
                    <span class="status <?php echo htmlspecialchars($data['status_kehadiran']); ?>">
                        <?php echo htmlspecialchars($data['status_kehadiran']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align: left; margin-left: 30px;"><br>
        <a href="index.php" class="btn">◀ Kembali ke Daftar</a>
    </div>
</div>

</body>
</html>