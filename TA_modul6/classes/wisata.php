<?php
class Wisata {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return mysqli_query($this->conn, "SELECT * FROM wisata");
    }

    public function tambah($data, $file) {
        $nama = $data['nama_wisata'];
        $lokasi = $data['lokasi'];
        $kategori = $data['kategori'];
        $deskripsi = $data['deskripsi'];

        $path = "uploads/" . time() . "_" . $file['name'];
        move_uploaded_file($file['tmp_name'], $path);

        mysqli_query($this->conn, "
            INSERT INTO wisata (nama_wisata,lokasi,kategori,deskripsi,file_path)
            VALUES ('$nama','$lokasi','$kategori','$deskripsi','$path')
        ");
    }

    public function delete($id) {
        mysqli_query($this->conn, "DELETE FROM wisata WHERE id=$id");
    }
}