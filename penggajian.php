
<?php
require_once "koneksi.php";

$dataKaryawan = $conn->query(
    "SELECT * FROM karyawan ORDER BY nama ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penggajian Karyawan</title>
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
        <h1>Penggajian Karyawan</h1>
        <p>Hitung gaji karyawan secara otomatis</p>
    </div>

    <div class="panel">

        <?php if ($dataKaryawan->num_rows === 0): ?>

            <div class="alert">
                Belum ada karyawan. Silakan tambahkan data karyawan terlebih dahulu.
            </div>
            <a href="index.php" class="btn">Kembali ke Dashboard</a>

        <?php else: ?>

        <form action="proses_gaji.php" method="POST" id="formGaji">

            <label>Pilih Karyawan</label>
            <select name="karyawan_id" id="karyawan" required>
                <option value="">-- Pilih Karyawan --</option>

                <?php while ($karyawan = $dataKaryawan->fetch_assoc()): ?>
                    <option
                        value="<?= (int)$karyawan['id']; ?>"
                        data-gaji="<?= (float)$karyawan['gaji_pokok']; ?>">
                        <?= e($karyawan['nama']); ?>
                        - <?= e($karyawan['jabatan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Tanggal Penggajian</label>
            <input type="date" name="tanggal" required>

            <label>Gaji Pokok</label>
            <input type="number" id="gaji_pokok" readonly>

            <label>Tunjangan</label>
            <input type="number" id="tunjangan"
                   value="0" readonly>

            <label>Potongan</label>
            <input type="number" name="potongan"
                   id="potongan" min="0" step="0.01"
                   value="0" required>

            <label>Total Gaji</label>
            <input type="number" id="total_gaji" readonly>

            <button type="submit">Simpan Penggajian</button>
            <a href="riwayat.php" class="btn btn-danger">Lihat Riwayat</a>

        </form>

        <?php endif; ?>
    </div>
</div>

<script>
const karyawan = document.getElementById("karyawan");
const gajiPokok = document.getElementById("gaji_pokok");
const tunjangan = document.getElementById("tunjangan");
const potongan = document.getElementById("potongan");
const totalGaji = document.getElementById("total_gaji");
const formGaji = document.getElementById("formGaji");

function hitungGaji() {
    const pilihan = karyawan.options[karyawan.selectedIndex];
    const pokok = Number(pilihan.dataset.gaji || 0);
    const tun = Number(tunjangan.value || 0);
    const pot = Number(potongan.value || 0);

    gajiPokok.value = pokok;
    totalGaji.value = pokok + tun - pot;
}

if (karyawan) {
    karyawan.addEventListener("change", hitungGaji);
    potongan.addEventListener("input", hitungGaji);

    formGaji.addEventListener("submit", function(event) {
        const pokok = Number(gajiPokok.value || 0);
        const tun = Number(tunjangan.value || 0);
        const pot = Number(potongan.value || 0);

        if (!karyawan.value || pokok + tun - pot < 0) {
            event.preventDefault();
            alert("Pilih karyawan dan pastikan potongan tidak melebihi total pendapatan.");
        }
    });
}
</script>

</body>
</html>
