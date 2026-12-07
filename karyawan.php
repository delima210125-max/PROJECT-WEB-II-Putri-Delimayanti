
<?php
require_once "koneksi.php";

$dataKaryawan = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>PAYROLL APP</h2>
    <a href="index.php">Dashboard</a>
    <a href="karyawan.php">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
</div>

<div class="main">
    <div class="header">
        <h1>Data Karyawan</h1>
        <p>Kelola data karyawan perusahaan</p>
    </div>

    <div class="panel">
        <a href="tambah_karyawan.php" class="btn">+ Tambah Karyawan</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>No. Telepon</th>
                <th>Gaji Pokok</th>
                <th>Aksi</th>
            </tr>

            <?php if ($dataKaryawan && $dataKaryawan->num_rows > 0): ?>
                <?php $no = 1; ?>

                <?php while ($karyawan = $dataKaryawan->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= e($karyawan['nama']); ?></td>
                        <td><?= e($karyawan['jabatan']); ?></td>
                        <td><?= e($karyawan['no_telp'] ?? ''); ?></td>
                        <td><?= rupiah($karyawan['gaji_pokok']); ?></td>
                        <td>
                            <form action="hapus_karyawan.php" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus karyawan ini?');">
                                <input type="hidden" name="id"
                                    value="<?= (int)$karyawan['id']; ?>">
                                <button type="submit" class="btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6">Belum ada data karyawan.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
