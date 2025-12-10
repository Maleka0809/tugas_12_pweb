<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; }
        .foto-siswa { width: 80px; height: 100px; object-fit: cover; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h1>Data Siswa</h1>
    <a href="form_tambah.php" class="btn">+ Tambah Data & Upload Foto</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Pas Foto</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
            $no = 1;
            
            // Cek jika data kosong
            if(mysqli_num_rows($query) == 0){
                echo "<tr><td colspan='4' align='center'>Belum ada data siswa.</td></tr>";
            } else {
                while($data = mysqli_fetch_array($query)){
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $data['nis']; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td>
                        <img src="images/<?php echo $data['foto']; ?>" class="foto-siswa" alt="Foto Siswa">
                    </td>
                </tr>
            <?php 
                }
            } 
            ?>
        </tbody>
    </table>
</body>
</html>