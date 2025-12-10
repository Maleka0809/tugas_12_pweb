<?php
// FILE: proses_upload.php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nis  = $_POST['nis'];
    $nama = $_POST['nama'];

    // Cek apakah user benar-benar memilih file
    if(empty($_FILES['foto']['name'])){
        die("Error: Anda belum memilih file foto!");
    }

    $foto_nama      = $_FILES['foto']['name'];
    $foto_tmp       = $_FILES['foto']['tmp_name'];
    $foto_error     = $_FILES['foto']['error'];
    
    // Folder tujuan
    $folder_simpan  = "images/";

    // 1. CEK FOLDER: Pastikan folder 'images' ada
    if (!is_dir($folder_simpan)) {
        // Coba buat folder secara otomatis jika belum ada
        mkdir($folder_simpan, 0777, true);
        if (!is_dir($folder_simpan)) {
            die("FATAL ERROR: Folder <b>'images'</b> tidak ditemukan dan gagal dibuat otomatis. Silakan buat folder bernama 'images' secara manual di tempat file ini berada.");
        }
    }

    // 2. CEK ERROR PHP: Apakah ada error dari sistem upload?
    if ($foto_error !== 0) {
        echo "<h1>Gagal Upload (Error Sistem)</h1>";
        echo "Kode Error: " . $foto_error . "<br>";
        if ($foto_error == 1) echo "Penyebab: File terlalu besar (melebihi 'upload_max_filesize' di php.ini).";
        if ($foto_error == 2) echo "Penyebab: File terlalu besar (melebihi batas form HTML).";
        die(); // Berhenti di sini
    }

    // Buat nama baru acak
    $foto_baru = rand() . '_' . $foto_nama;

    // 3. PROSES PEMINDAHAN FILE
    if (move_uploaded_file($foto_tmp, $folder_simpan . $foto_baru)) {
        
        // Simpan ke database
        $query = "INSERT INTO siswa (nis, nama, foto) VALUES ('$nis', '$nama', '$foto_baru')";
        $result = mysqli_query($koneksi, $query);

        if($result) {
            echo "<h1>BERHASIL!</h1>";
            echo "Data sudah masuk. <a href='index.php'>Lihat Data</a>";
        } else {
            echo "Gagal query database: " . mysqli_error($koneksi);
        }

    } else {
        echo "<h1>GAGAL MOVE_UPLOADED_FILE</h1>";
        echo "Sistem gagal memindahkan file.<br>";
        echo "Cek Permissions folder 'images' (klik kanan folder > Properties).";
    }

} else {
    echo "Akses dilarang. Silakan dari form tambah.";
}
?>