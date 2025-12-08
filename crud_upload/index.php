<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Absensi Mahasiswa</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #5e5e5eff; color: white; }
        img { max-width: 80px; height: auto;}
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
        .aksi { white-space: nowrap; }
    </style>
</head>
<body>
    <h1>📊 Data Absensi Mahasiswa</h1>
    <a href="tambah.php">➕ Mulai Absensi</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>NPM</th>
                <th>Kelas</th>
                <th>Status Kehadiran</th>
                <th>Bukti Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM absensi ORDER BY id DESC";
            $result = mysqli_query($koneksi, $query);
            if (!$result) {
                die("Query gagal: " . mysqli_error($koneksi));
            }

            $no = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                        <td><?php echo htmlspecialchars($row['npm']); ?></td>
                        <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                        <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>
                        <td style="text-align: center;">
                            <?php if (!empty($row['bukti_foto'])): ?>
                                <img src="gambar/<?php echo htmlspecialchars($row['bukti_foto']); ?>" alt="Bukti Foto">
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td class="aksi">
                            <a href="detail.php?id=<?php echo (int)$row['id']; ?>">Detail</a> | 
                            <a href="edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a> |
                            <a href="hapus.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Yakin hapus data <?php echo addslashes($row['nama_mahasiswa']); ?>?')">Hapus</a>
                        </td>
                    </tr>
                    <?php
                    $no++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center; padding:20px;'>belum ada data absensi</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>