
<?php
require_once "koneksi.php";

$dataGaji = $conn->query(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.tanggal DESC, p.id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Penggajian</title>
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
        <h1>Riwayat Penggajian</h1>
        <p>Daftar transaksi pembayaran gaji karyawan</p>
    </div>

    <div class="panel">
        <a href="penggajian.php" class="btn">+ Buat Penggajian</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
                <th>Tanggal</th>
            </tr>

            <?php if ($dataGaji && $dataGaji->num_rows > 0): ?>
                <?php $no = 1; ?>

                <?php while ($gaji = $dataGaji->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= e($gaji['nama']); ?></td>
                        <td><?= e($gaji['jabatan']); ?></td>
                        <td><?= rupiah($gaji['gaji_pokok']); ?></td>
                        <td><?= rupiah($gaji['tunjangan']); ?></td>
                        <td><?= rupiah($gaji['potongan']); ?></td>
                        <td><strong><?= rupiah($gaji['gaji_bersih']); ?></strong></td>
                        <td><?= e($gaji['tanggal']); ?></td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="8">Belum ada riwayat penggajian.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
