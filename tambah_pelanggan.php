<?php
require 'koneksi.php';

$daftarJenis = mysqli_query($koneksi, 'SELECT id_jenis, jenis FROM jenis_pelanggan ORDER BY id_jenis');

$error = '';
$nama = trim($_POST['nama_pelanggan'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$noHp = trim($_POST['no_handphone'] ?? '');
$jenisInput = $_POST['id_jenis'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idJenis = filter_var($jenisInput, FILTER_VALIDATE_INT);

    if ($nama === '' || $alamat === '' || $noHp === '' || $idJenis === false || $idJenis < 1) {
        $error = 'Isi semua data pelanggan dengan benar.';
    } else {
        $cek = mysqli_prepare($koneksi, 'SELECT COUNT(*) FROM jenis_pelanggan WHERE id_jenis = ?');
        mysqli_stmt_bind_param($cek, 'i', $idJenis);
        mysqli_stmt_execute($cek);
        mysqli_stmt_bind_result($cek, $jumlahJenis);
        mysqli_stmt_fetch($cek);
        mysqli_stmt_close($cek);

        if ((int) $jumlahJenis === 0) {
            $error = 'Jenis pelanggan tidak ditemukan.';
        } else {
            $sql = 'INSERT INTO pelanggan (id_jenis, nama_pelanggan, alamat, no_handphone) VALUES (?, ?, ?, ?)';
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'isss', $idJenis, $nama, $alamat, $noHp);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header('Location: pelanggan.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Pelanggan</title>
</head>
<body>
    <h1>Tambah Pelanggan</h1>
    <?php if ($error !== ''): ?><p><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <p>Nama Pelanggan: <input name="nama_pelanggan" value="<?= e($nama) ?>" required></p>
        <p>Jenis Pelanggan:
            <select name="id_jenis" required>
                <option value="">Pilih jenis</option>
                <?php while ($item = mysqli_fetch_assoc($daftarJenis)): ?>
                    <?php $terpilih = (string) $jenisInput === (string) $item['id_jenis']; ?>
                    <option value="<?= e($item['id_jenis']) ?>" <?= $terpilih ? 'selected' : '' ?>>
                        <?= e($item['jenis']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Alamat: <textarea name="alamat" required><?= e($alamat) ?></textarea></p>
        <p>No. Handphone: <input name="no_handphone" value="<?= e($noHp) ?>" required></p>
        <button type="submit">Simpan</button>
    </form>
    <p><a href="pelanggan.php">Kembali</a></p>
</body>
</html>
