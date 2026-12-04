<?php
require 'koneksi.php';

$error = '';

// Proses Tambah Jenis Pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $jenis = trim($_POST['jenis'] ?? '');
    if ($jenis === '') {
        $error = 'Nama jenis pelanggan tidak boleh kosong.';
    } else {
        try {
            $stmt = mysqli_prepare($koneksi, 'INSERT INTO jenis_pelanggan (jenis) VALUES (?)');
            mysqli_stmt_bind_param($stmt, 's', $jenis);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: jenis_pelanggan.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'Jenis pelanggan sudah ada atau gagal disimpan.';
        }
    }
}

// Proses Hapus Jenis Pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'hapus') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id && $id > 0) {
        try {
            $stmt = mysqli_prepare($koneksi, 'DELETE FROM jenis_pelanggan WHERE id_jenis = ?');
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: jenis_pelanggan.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'Tidak dapat dihapus karena jenis ini masih dipakai oleh data pelanggan.';
        }
    }
}

$hasil = mysqli_query($koneksi, 'SELECT id_jenis, jenis FROM jenis_pelanggan ORDER BY id_jenis');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Jenis Pelanggan</title>
    <style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }
    body {
        background-color: #f0f2f5;
        color: #333333;
        padding: 30px 40px;
    }
    /* Membuat seluruh halaman rapi di tengah tanpa ubah HTML */
    body > * {
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }
    /* Navigasi Atas & Garis Pemisah */
    a {
        text-decoration: none;
        color: #007bff;
        font-weight: 600;
        font-size: 14px;
        transition: 0.2s;
    }
    a:hover {
        color: #0056b3;
    }
    hr {
        border: none;
        border-top: 1px solid #dcdcdc;
        margin: 15px auto 20px auto;
    }
    /* Judul Halaman */
    h1, h2 {
        margin-bottom: 18px;
        color: #1f2937;
        font-size: 24px;
    }
    /* Form Input & Tombol Tambah Jenis */
    form {
        margin-bottom: 22px;
        display: flex;
        gap: 10px;
        align-items: center;
    }
    input[type="text"] {
        padding: 9px 14px;
        border: 1px solid #cccccc;
        border-radius: 6px;
        font-size: 14px;
        width: 260px;
        background-color: #ffffff;
        transition: border-color 0.2s;
    }
    input[type="text"]:focus {
        border-color: #007bff;
        outline: none;
    }
    form button, input[type="submit"] {
        background-color: #28a745;
        color: #ffffff;
        padding: 9px 18px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(40, 167, 69, 0.25);
        transition: 0.2s;
    }
    form button:hover, input[type="submit"]:hover {
        background-color: #218838;
        transform: translateY(-1px);
    }
    /* Desain Tabel Modern */
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        font-size: 14px;
    }
    table th, table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #eef0f3;
    }
    table th {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: #ffffff;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    table tr:last-child td {
        border-bottom: none;
    }
    table tr:hover {
        background-color: #f8faff;
    }
    /* Tombol Hapus di dalam Tabel (Otomatis Merah) */
    td button, td a {
        background-color: #dc3545;
        color: #ffffff !important;
        padding: 6px 14px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: 0.2s;
        display: inline-block;
    }
    td button:hover, td a:hover {
        background-color: #c82333;
    }
    /* Agar form di dalam tabel (jika tombol Hapus pakai form) tidak ikut melebar */
    td form {
        margin-bottom: 0;
        display: inline;
    }
</style>

</head>
<body>
    <!-- Menu Navigasi Antar Tabel -->
    <nav>
        <a href="index.php">Data Produk</a> |
        <a href="pelanggan.php">Data Pelanggan</a> |
        <a href="jenis_pelanggan.php"><strong>Data Jenis Pelanggan</strong></a>
    </nav>
    <hr>

    <h1>Data Jenis Pelanggan</h1>
    <?php if ($error !== ''): ?><p style="color:red;"><?= e($error) ?></p><?php endif; ?>

    <!-- Form Tambah Jenis -->
    <form method="post">
        <input type="hidden" name="aksi" value="tambah">
        <input name="jenis" placeholder="Contoh: vip / grosir" required>
        <button type="submit">Tambah Jenis</button>
    </form>
    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID Jenis</th>
            <th>Jenis Pelanggan</th>
            <th>Aksi</th>
        </tr>
        <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= e($baris['id_jenis']) ?></td>
            <td><?= e($baris['jenis']) ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= e($baris['id_jenis']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
