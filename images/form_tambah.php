<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-container { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; width: 400px; }
        input[type=text], input[type=file] { width: 100%; padding: 8px; margin: 5px 0 15px 0; box-sizing: border-box; }
        button { background-color: #007bff; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        a { text-decoration: none; color: #333; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>Form Upload Data Siswa</h1>
    <div class="form-container">
        <form action="proses_upload.php" method="post" enctype="multipart/form-data">
            
            <label>NIS:</label>
            <input type="text" name="nis" placeholder="Contoh: 12345" required>

            <label>Nama Lengkap:</label>
            <input type="text" name="nama" placeholder="Nama Siswa" required>

            <label>Pas Foto (JPG/PNG):</label>
            <input type="file" name="foto" required>

            <button type="submit" name="simpan">Simpan Data</button>
            <a href="index.php">Batal</a>
        </form>
    </div>
</body>
</html>