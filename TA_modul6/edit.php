<?php
session_start();
require_once 'config/auth.php';
require_once 'config/db.php';
require_once 'classes/Wisata.php';

$wisata = new Wisata($conn);

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];
$data = $wisata->getById($id);

if (!$data) {
    header('Location: index.php');
    exit;
}

$error = '';

if (isset($_POST['update'])) {
    if ($wisata->update($id, $_POST, $_FILES['foto'])) {
        header('Location: index.php');
        exit;
    } else {
        $error = $_SESSION['msg'] ?? 'Data gagal diupdate.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Wisata</title>
    <style>
        body { font-family:Arial, sans-serif; background:#f5f5f5; }
        .box { width:700px; max-width:90%; margin:30px auto; background:#fff; padding:24px; border-radius:12px; box-shadow:0 1px 4px rgba(0,0,0,.08); }
        input, select, textarea { width:100%; padding:10px; margin:8px 0 14px; box-sizing:border-box; }
        button, a { padding:10px 14px; border:none; border-radius:8px; text-decoration:none; cursor:pointer; }
        button { background:#ffc107; color:#000; }
        a { background:#6c757d; color:#fff; }
        img { margin-bottom:12px; border-radius:8px; }
        .error { color:#dc3545; margin-bottom:10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Edit Data Wisata</h2>
        <?php if ($error): ?><div class="error"><?= $error; ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Wisata</label>
            <input type="text" name="nama_wisata" value="<?= htmlspecialchars($data['nama_wisata']); ?>" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']); ?>" required>

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="Wisata Alam" <?= $data['kategori'] == 'Wisata Alam' ? 'selected' : ''; ?>>Wisata Alam</option>
                <option value="Wisata Sejarah" <?= $data['kategori'] == 'Wisata Sejarah' ? 'selected' : ''; ?>>Wisata Sejarah</option>
                <option value="Wisata Kuliner" <?= $data['kategori'] == 'Wisata Kuliner' ? 'selected' : ''; ?>>Wisata Kuliner</option>
                <option value="Wisata Religi" <?= $data['kategori'] == 'Wisata Religi' ? 'selected' : ''; ?>>Wisata Religi</option>
            </select>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>

            <label>Foto Saat Ini</label><br>
            <?php if (!empty($data['file_name'])): ?>
                <img src="<?= htmlspecialchars($data['file_path']); ?>" width="120" alt="foto"><br>
            <?php else: ?>
                <p>Tidak ada foto.</p>
            <?php endif; ?>

            <label>Ganti Foto Wisata</label>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png">

            <button type="submit" name="update">Update</button>
            <a href="index.php">Kembali</a>
        </form>
    </div>
</body>
</html>