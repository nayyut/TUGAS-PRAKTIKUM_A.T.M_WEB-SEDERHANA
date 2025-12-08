<!DOCTYPE html>
<html>
<head>
    <title>➕ Tambah Absensi</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 20px; 
            margin: 0;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #000000ff;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.1);
        }

        /* Radio button styling */
        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
            margin: 10px 0;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .radio-option input[type="radio"] {
            width: auto;
            margin: 0;
        }

    
        button[type="submit"]:hover {
            background-color: #2980b9;
        }

        /* File input styling */
        input[type="file"] {
            padding: 8px 0;
        }

        /* Mobile responsiveness */
        @media (max-width: 500px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            .radio-group {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Absensi</h1>
        <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
            <label>Nama Mahasiswa</label><br>
            <input type="text" name="nama_mahasiswa" required><br><br>
            
            <label>NPM</label><br>
            <input type="text" name="npm" required maxlength="13"><br><br>

            <label>Kelas</label><br>
            <input type="text" name="kelas" required maxlength="2"><br><br>

            <label>Status Kehadiran</label><br>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" name="status_kehadiran" value="Hadir" checked> Hadir
                </div>
                <div class="radio-option">
                    <input type="radio" name="status_kehadiran" value="Sakit"> Sakit
                </div>
                <div class="radio-option">
                    <input type="radio" name="status_kehadiran" value="Izin"> Izin
                </div>
            </div><br>

            <label>Konfirmasi Kehadiran (Foto)</label><br>
            <input type="file" name="bukti_foto" accept="image/*" required><br><br>
            
            <button type="submit">Simpan Kehadiran</button>
        </form>
    </div>
</body>
</html>