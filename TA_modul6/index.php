<?php
session_start();
require 'config/auth.php';
require 'config/db.php';
require 'classes/Wisata.php';

$wisata = new Wisata($conn);
$data = $wisata->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Pariwisata Garut</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; }
        .navbar { background:#fff; padding:14px 24px; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; align-items:center; }
        .container { width:90%; max-width:1100px; margin:24px auto; }
        .cards { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px; }
        .card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 1px 4px rgba(0,0,0,.08); text-align:center; }
        .card h2 { margin:0; color:#0d6efd; font-size:32px; }
        .top-actions { display:flex; justify-content:space-between; align-items:center; margin:20px 0; }
        .btn { display:inline-block; padding:10px 14px; text-decoration:none; border-radius:8px; border:none; cursor:pointer; }
        .btn-primary { background:#0d6efd; color:#fff; }
        .btn-warning { background:#ffc107; color:#000; }
        .btn-danger { background:#dc3545; color:#fff; }
        .btn-light { background:#fff; color:#000; border:1px solid #ccc; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.08); }
        th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; vertical-align:top; }
        th { background:#fafafa; }
        img { border-radius:8px; }
        .actions a { margin-right:8px; }
        .empty { padding:20px; background:#fff; border-radius:12px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div><strong>Sistem Informasi Pariwisata Garut</strong></div>
        <div>
            Halo, <?= htmlspecialchars($_SESSION['nama']); ?> |
            <a href="logout.php" class="btn btn-light">Keluar</a>
        </div>
    </div>

    <div class="container">
        <div class="cards">
            <div class="card">
                <p>Total Destinasi</p>
            </div>
            <div class="card">
                <p>Kategori Wisata</p>
            </div>
            <div class="card">
                <p>Foto Terupload</p>
            </div>
        </div>

        <div class="top-actions">
            <h2>Data Destinasi Wisata</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Wisata</a>
        </div>

      <?php if (!empty($data_wisata)): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Wisata</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($data_wisata)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_wisata']); ?></td>
                <td><?= htmlspecialchars($row['lokasi']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                <td>
                    <?php if (!empty($row['file_name'])): ?>
                        <img src="<?= htmlspecialchars($row['file_path']); ?>" width="90" alt="foto">
                    <?php else: ?>
                        Tidak ada foto
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <div class="empty">Belum ada data wisata.</div>
        <?php endif; ?>
    </div>
</body>
</html>