<?php
session_start();

if (isset($_POST['login'])) {
    $_SESSION['login'] = true;
    $_SESSION['nama'] = $_POST['username'];

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Informasi Pariwisata Garut</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
        }
        .box {
            width: 360px;
            margin: 80px auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }
        h2 { margin-top: 0; }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        .hint {
            font-size: 13px;
            color: #666;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login Admin</h2>
        <p>Sistem Informasi Pariwisata Garut</p>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>

        <div class="hint">Login default: admin / admin123</div>
    </div>
</body>
</html>