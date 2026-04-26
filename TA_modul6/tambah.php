<?php
require 'config/db.php';
require 'classes/Wisata.php';

$wisata = new Wisata($conn);

if (isset($_POST['simpan'])) {
    $wisata->tambah($_POST, $_FILES['foto']);
    header("Location: index.php");
}
?>

<div class="box">
    <h2>Tambah Data Wisata</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Wisata</label>
        <input type="text" name="nama_wisata" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi" required>

        <label>Kategori</label>
        <input type="text" name="kategori" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required></textarea>

        <label>Foto</label>
        <input type="file" name="foto">

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-light">Kembali</a>
        </div>

    </form>
</div>