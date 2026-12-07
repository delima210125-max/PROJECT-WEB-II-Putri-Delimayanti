<?php
require 'koneksi.php';

$pesan = "";
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id_barang'] ?? null,
                     FILTER_VALIDATE_INT);

    $jumlah = filter_var($_POST['jumlah'] ?? null,
                         FILTER_VALIDATE_INT);

    $bayar = filter_var($_POST['bayar'] ?? null,
                        FILTER_VALIDATE_INT);

    if (!$id || !$jumlah || $jumlah < 1 ||
        $bayar === false || $bayar < 0) {
        $pesan = "Input transaksi tidak valid.";
    } else {
        try {
            $koneksi->beginTransaction();

            $stmt = $koneksi->prepare(
                "SELECT * FROM barang
                 WHERE id_barang = ? FOR UPDATE"
            );
            $stmt->execute([$id]);
            $barang = $stmt->fetch();

            if (!$barang) {
                throw new Exception("Barang tidak ditemukan.");
            }

            if ($jumlah > $barang['stok']) {
                throw new Exception("Stok tidak mencukupi.");
            }

            $total = $barang['harga'] * $jumlah;

            if ($bayar < $total) {
                throw new Exception("Uang pembayaran kurang.");
            }

            $kembalian = $bayar - $total;

            $stmt = $koneksi->prepare(
                "INSERT INTO penjualan
                 (total,bayar,kembalian)
                 VALUES (?,?,?)"
            );
            $stmt->execute([$total, $bayar, $kembalian]);

            $idPenjualan = $koneksi->lastInsertId();

            $stmt = $koneksi->prepare(
                "INSERT INTO detail_penjualan
                 (id_penjualan,id_barang,jumlah,harga,subtotal)
                 VALUES (?,?,?,?,?)"
            );
            $stmt->execute([
                $idPenjualan,
                $id,
                $jumlah,
                $barang['harga'],
                $total
            ]);

            $stmt = $koneksi->prepare(
                "UPDATE barang SET stok = stok - ?
                 WHERE id_barang = ?"
            );
            $stmt->execute([$jumlah, $id]);

            $koneksi->commit();

            $hasil = [
                'barang' => $barang['nama_barang'],
                'jumlah' => $jumlah,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian
            ];

            $pesan = "Transaksi berhasil disimpan.";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            $pesan = $e instanceof PDOException
                ? "Terjadi kesalahan database."
                : $e->getMessage();
        }
    }
}

$barangList = $koneksi->query(
    "SELECT * FROM barang WHERE stok > 0
     ORDER BY nama_barang"
)->fetchAll();
?>

<h2>Transaksi Kasir Minimarket</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
    Pilih Barang:<br>
    <select name="id_barang" required>
        <?php foreach ($barangList as $b): ?>
            <option value="<?= (int)$b['id_barang'] ?>">
                <?= htmlspecialchars($b['nama_barang']) ?>
                - Rp <?= number_format($b['harga'], 0, ',', '.') ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    Jumlah:<br>
    <input type="number" name="jumlah"
           min="1" required><br><br>

    Uang Pembayaran:<br>
    <input type="number" name="bayar"
           min="0" required><br><br>

    <button type="submit">Proses Transaksi</button>
</form>

<?php if ($hasil): ?>
    <h3>Struk Pembayaran</h3>

    <p>Barang: <?= htmlspecialchars($hasil['barang']) ?></p>
    <p>Jumlah: <?= $hasil['jumlah'] ?></p>

    <p>Total: Rp
        <?= number_format($hasil['total'], 0, ',', '.') ?>
    </p>

    <p>Bayar: Rp
        <?= number_format($hasil['bayar'], 0, ',', '.') ?>
    </p>

    <p>Kembalian: Rp
        <?= number_format($hasil['kembalian'], 0, ',', '.') ?>
    </p>

    <button onclick="window.print()">Cetak Struk</button>
<?php endif; ?>

<p><a href="index.php">Kembali</a></p>