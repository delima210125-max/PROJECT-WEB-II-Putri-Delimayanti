
<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID karyawan tidak valid.");
}

$stmt = $conn->prepare("DELETE FROM karyawan WHERE id = ?");

$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    die("Gagal menghapus data karyawan.");
}

$stmt->close();

header("Location: index.php");
exit;
?>
