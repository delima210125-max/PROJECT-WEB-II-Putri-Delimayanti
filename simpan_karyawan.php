<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_karyawan.php");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$no_telp = trim($_POST['no_telp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$gaji_pokok = $_POST['gaji_pokok'] ?? '';

if (
    $nama === '' ||
    $jabatan === '' ||
    !is_numeric($gaji_pokok) ||
    (float)$gaji_pokok < 0
) {
    die("Data tidak valid. Silakan kembali dan periksa isian.");
}

$sql = "INSERT INTO karyawan
        (nama, jabatan, no_telp, alamat, gaji_pokok)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $koneksi->prepare($sql);
$stmt->execute([
    $nama,
    $jabatan,
    $no_telp,
    $alamat,
    $gaji_pokok
]);

header("Location: karyawan.php");
exit;
?>