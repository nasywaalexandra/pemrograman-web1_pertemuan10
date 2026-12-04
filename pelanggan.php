<?php
// 1. Koneksi Langsung ke Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web1_pertemuan09";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// 2. Pengaturan Pagination
$batas = 10; // Jumlah pelanggan yang tampil per halaman
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

// Menghitung total seluruh data pelanggan
$data_semua = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$jumlah_data = mysqli_num_rows($data_semua);
$total_halaman = ceil($jumlah_data / $batas);

// 3. Query Mengambil Data Pelanggan + Kolom 'jenis' dari tabel jenis_pelanggan
$query = "SELECT pelanggan.*, jenis_pelanggan.jenis 
          FROM pelanggan 
          LEFT JOIN jenis_pelanggan ON pelanggan.id_jenis = jenis_pelanggan.id_jenis 
          ORDER BY pelanggan.id_pelanggan ASC 
          LIMIT $halaman_awal, $batas";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pelanggan</title>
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
        max-width: 1000px;
        margin-left: auto;
        margin-right: auto;
    }
    /* Judul Halaman */
    h1, h2 {
        margin-top: 10px;
        margin-bottom: 15px;
        color: #1f2937;
        font-size: 24px;
    }
    /* Gaya Link Navigasi Umum */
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
    /* Tombol Tambah Pelanggan (Otomatis jadi tombol hijau) */
    a[href*="tambah"] {
        display: inline-block;
        background-color: #28a745;
        color: #ffffff !important;
        padding: 8px 15px;
        border-radius: 6px;
        margin-left: 8px;
        margin-bottom: 18px;
        box-shadow: 0 2px 6px rgba(40, 167, 69, 0.25);
    }
    a[href*="tambah"]:hover {
        background-color: #218838;
        transform: translateY(-1px);
    }
    /* Khusus tombol Logout (Jika ditambahkan nanti) */
    a[href*="logout"] {
        background-color: #dc3545;
        color: #ffffff !important;
        padding: 6px 14px;
        border-radius: 6px;
        float: right;
    }
    /* Desain Tabel Modern */
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-top: 10px;
        margin-bottom: 22px;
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
    /* Mempercantik Tombol Edit & Hapus otomatis */
    td button, td a {
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: 0.2s;
        margin-right: 4px;
    }
    /* Tombol Edit (Kuning) */
    td a:first-child button, td > button:first-child, td > a:first-child {
        background-color: #ffc107;
        color: #212529;
    }
    td a:first-child button:hover, td > button:first-child:hover, td > a:first-child:hover {
        background-color: #e0a800;
    }
    /* Tombol Hapus (Merah) */
    td a:last-child button, td > button:last-child, td > a:last-child {
        background-color: #dc3545;
        color: #ffffff;
    }
    td a:last-child button:hover, td > button:last-child:hover, td > a:last-child:hover {
        background-color: #c82333;
    }
    /* Pagination (Nomor Halaman) */
    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 15px;
    }
    .pagination a, .pagination span {
        padding: 8px 13px;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        text-decoration: none;
        color: #007bff;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .pagination a:hover {
        background-color: #e9ecef;
    }
    .pagination .active, .pagination a.active {
        background-color: #007bff;
        color: #ffffff;
        border-color: #007bff;
    }
</style>

</head>
<body>

    <h1>Daftar Pelanggan</h1>

    <!-- Menu Navigasi Atas -->
    <p>
        <a href="index.php">Daftar Produk</a> | 
        <a href="tambah_pelanggan.php">Tambah Pelanggan</a>
    </p>

    <!-- Tabel Pelanggan -->
    <table>
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Jenis</th>
                <th>Alamat</th>
                <th>No. Handphone</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['nama_pelanggan']; ?></td>
                <td><?= $row['jenis']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['no_handphone']; ?></td>
                <td>
                    <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan']; ?>"><button type="button">Edit</button></a>
                    <a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan']; ?>" onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"><button type="button">Hapus</button></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Tombol Navigasi Halaman (Pagination) -->
    <div class="pagination">
        <?php if ($halaman > 1) : ?>
            <a href="?halaman=<?= $previous; ?>">&laquo; Sebelumnya</a>
        <?php endif; ?>

        <?php for ($x = 1; $x <= $total_halaman; $x++) : ?>
            <a href="?halaman=<?= $x; ?>" class="<?= ($halaman == $x) ? 'active' : ''; ?>">
                <?= $x; ?>
            </a>
        <?php endfor; ?>

        <?php if ($halaman < $total_halaman) : ?>
            <a href="?halaman=<?= $next; ?>">Selanjutnya &raquo;</a>
        <?php endif; ?>
    </div>

</body>
</html>
