
<?php
require_once "koneksi.php";

// Memastikan data dikirim melalui formulir
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Mengambil data dari formulir
$id = filter_var(
    $_POST['karyawan_id'] ?? null,
    FILTER_VALIDATE_INT
);

$potongan = filter_var(
    $_POST['potongan'] ?? null,
    FILTER_VALIDATE_FLOAT
);

$tanggal = $_POST['tanggal'] ?? '';

// Memeriksa format tanggal
$date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

if (
    !$id ||
    $id < 1 ||
    $potongan === false ||
    $potongan < 0 ||
    !$date ||
    $date->format('Y-m-d') !== $tanggal
) {
    exit("Data penggajian tidak valid.");
}

// =====================================
// VALIDASI TANGGAL PENGGAJIAN
// =====================================

$hariIni = new DateTimeImmutable('today');

// Tidak boleh menggaji untuk tanggal mendatang
if ($date > $hariIni) {
    exit(
        "GAGAL! Penggajian untuk bulan yang belum tiba tidak diperbolehkan.
        <br><a href='index.php'>Kembali ke Dashboard</a>"
    );
}

// =====================================
// MEMERIKSA PENGGAJIAN BULANAN
// =====================================

$tanggalAwal = $date
    ->modify('first day of this month')
    ->format('Y-m-d');

$tanggalAkhir = $date
    ->modify('first day of next month')
    ->format('Y-m-d');

// Memeriksa apakah karyawan sudah menerima gaji bulan tersebut
$cek = $conn->prepare(
    "SELECT id FROM penggajian
     WHERE karyawan_id = ?
     AND tanggal >= ?
     AND tanggal < ?
     LIMIT 1"
);

$cek->bind_param(
    "iss",
    $id,
    $tanggalAwal,
    $tanggalAkhir
);

$cek->execute();

if ($cek->get_result()->num_rows > 0) {
    exit(
        "GAGAL! Karyawan sudah menerima gaji pada bulan tersebut.
        <br><a href='index.php'>Kembali ke Dashboard</a>"
    );
}

// =====================================
// MENGAMBIL DATA GAJI KARYAWAN
// =====================================

$stmt = $conn->prepare(
    "SELECT gaji_pokok, tunjangan
     FROM karyawan
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    exit("Karyawan tidak ditemukan.");
}

// =====================================
// MENGHITUNG GAJI BERSIH
// =====================================

$gaji_pokok = (float) $karyawan['gaji_pokok'];
$tunjangan = (float) $karyawan['tunjangan'];

if ($potongan > ($gaji_pokok + $tunjangan)) {
    exit("Potongan tidak boleh melebihi total gaji.");
}

$gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

// =====================================
// MENYIMPAN TRANSAKSI PENGGAJIAN
// =====================================

$simpan = $conn->prepare(
    "INSERT INTO penggajian
    (karyawan_id, tanggal, gaji_pokok,
     tunjangan, potongan, gaji_bersih)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$simpan->bind_param(
    "isdddd",
    $id,
    $tanggal,
    $gaji_pokok,
    $tunjangan,
    $potongan,
    $gaji_bersih
);

if (!$simpan->execute()) {
    exit("Gagal menyimpan data penggajian.");
}

// Jika berhasil, kembali ke dashboard
header("Location: index.php");
exit;
?>
