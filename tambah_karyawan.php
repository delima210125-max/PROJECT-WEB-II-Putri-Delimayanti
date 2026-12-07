```php
<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$jabatan = trim($_POST["jabatan"] ?? "");

if ($nama === "" || $jabatan === "") {
    exit("Data karyawan tidak valid.");
}

$stmtJabatan = $conn->prepare(
    "SELECT nama_jabatan, gaji_pokok, tunjangan
     FROM jabatan
     WHERE nama_jabatan = ?
     LIMIT 1"
);

if (!$stmtJabatan) {
    exit("Gagal menyiapkan pencarian jabatan.");
}

$stmtJabatan->bind_param("s", $jabatan);
$stmtJabatan->execute();
$dataJabatan = $stmtJabatan->get_result()->fetch_assoc();
$stmtJabatan->close();

if (!$dataJabatan) {
    exit("Jabatan tidak ditemukan.");
}

$gaji = (int)$dataJabatan["gaji_pokok"];
$tunjangan = (int)$dataJabatan["tunjangan"];

$resultNIK = $conn->query(
    "SELECT MAX(CAST(SUBSTRING(nik, 4) AS UNSIGNED)) AS nomor
     FROM karyawan
     WHERE nik LIKE 'KRY%'"
);

if (!$resultNIK) {
    exit("Gagal membuat nomor induk karyawan.");
}

$dataNIK = $resultNIK->fetch_assoc();
$nomorBaru = ((int)($dataNIK["nomor"] ?? 0)) + 1;
$nik = "KRY" . str_pad($nomorBaru, 3, "0", STR_PAD_LEFT);

$stmt = $conn->prepare(
    "INSERT INTO karyawan
     (nik, nama, jabatan, gaji_pokok, tunjangan)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    exit("Gagal menyiapkan penyimpanan data karyawan.");
}

$stmt->bind_param(
    "sssii",
    $nik,
    $nama,
    $jabatan,
    $gaji,
    $tunjangan
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: index.php#karyawan");
    exit;
}

$stmt->close();
exit("Gagal menyimpan data karyawan.");
?>
```