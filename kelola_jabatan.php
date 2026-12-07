
<?php
require_once "koneksi.php";

$pesan = "";
$jenisPesan = "success";

// Fungsi validasi angka
function angkaValid($nilai) {
    $nilai = trim((string)$nilai);

    if ($nilai === "" || !ctype_digit($nilai)) {
        return false;
    }

    return (int)$nilai;
}

// PROSES TAMBAH JABATAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["aksi"] ?? "") === "tambah") {

    $nama = trim($_POST["nama_jabatan"] ?? "");
    $gaji = angkaValid($_POST["gaji_pokok"] ?? "");
    $tunjangan = angkaValid($_POST["tunjangan"] ?? "");

    if ($nama === "" || $gaji === false || $tunjangan === false) {
        $pesan = "Data jabatan tidak valid. Isi nama dan angka gaji dengan benar.";
        $jenisPesan = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sii", $nama, $gaji, $tunjangan);

        if ($stmt->execute()) {
            header("Location: kelola_jabatan.php?status=tambah");
            exit;
        } else {
            $pesan = "Gagal menambahkan jabatan. Nama jabatan mungkin sudah digunakan.";
            $jenisPesan = "error";
        }
    }
}

// PROSES EDIT JABATAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["aksi"] ?? "") === "edit") {

    $id = (int)($_POST["id"] ?? 0);
    $nama = trim($_POST["nama_jabatan"] ?? "");
    $gaji = angkaValid($_POST["gaji_pokok"] ?? "");
    $tunjangan = angkaValid($_POST["tunjangan"] ?? "");

    if ($id <= 0 || $nama === "" || $gaji === false || $tunjangan === false) {
        $pesan = "Data perubahan tidak valid.";
        $jenisPesan = "error";
    } else {
        $stmt = $conn->prepare(
            "UPDATE jabatan
             SET nama_jabatan = ?, gaji_pokok = ?, tunjangan = ?
             WHERE id = ?"
        );

        $stmt->bind_param("siii", $nama, $gaji, $tunjangan, $id);

        if ($stmt->execute()) {
            header("Location: kelola_jabatan.php?status=edit");
            exit;
        } else {
            $pesan = "Gagal mengubah jabatan. Nama mungkin sudah digunakan.";
            $jenisPesan = "error";
        }
    }
}

// PROSES HAPUS JABATAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["aksi"] ?? "") === "hapus") {

    $id = (int)($_POST["id"] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare(
            "SELECT nama_jabatan FROM jabatan WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $jabatan = $stmt->get_result()->fetch_assoc();

        if ($jabatan) {
            $cek = $conn->prepare(
                "SELECT COUNT(*) AS total
                 FROM karyawan WHERE jabatan = ?"
            );
            $cek->bind_param("s", $jabatan["nama_jabatan"]);
            $cek->execute();
            $terpakai = $cek->get_result()->fetch_assoc()["total"];

            if ($terpakai > 0) {
                $pesan = "Jabatan tidak dapat dihapus karena masih digunakan karyawan.";
                $jenisPesan = "error";
            } else {
                $hapus = $conn->prepare(
                    "DELETE FROM jabatan WHERE id = ?"
                );
                $hapus->bind_param("i", $id);

                if ($hapus->execute()) {
                    header("Location: kelola_jabatan.php?status=hapus");
                    exit;
                } else {
                    $pesan = "Gagal menghapus jabatan.";
                    $jenisPesan = "error";
                }
            }
        }
    }
}

// PESAN BERHASIL
if (isset($_GET["status"])) {
    if ($_GET["status"] === "tambah") {
        $pesan = "Jabatan baru berhasil ditambahkan!";
    } elseif ($_GET["status"] === "edit") {
        $pesan = "Data jabatan berhasil diperbarui!";
    } elseif ($_GET["status"] === "hapus") {
        $pesan = "Jabatan berhasil dihapus!";
    }
}

// DATA JABATAN
$dataJabatan = $conn->query(
    "SELECT * FROM jabatan ORDER BY id ASC"
);

// DATA EDIT
$editData = null;

if (isset($_GET["edit"])) {
    $idEdit = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM jabatan WHERE id = ?"
    );
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Jabatan | PAYROLL APP</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fbf5f7;
    color: #49343f;
}

.sidebar {
    position: fixed;
    width: 245px;
    height: 100vh;
    background: linear-gradient(180deg, #572638, #78384f);
    padding: 30px 20px;
    color: white;
}

.brand {
    font-size: 19px;
    font-weight: bold;
    letter-spacing: 1px;
    padding-bottom: 25px;
    border-bottom: 1px solid #ffffff30;
}

.brand span {
    display: block;
    font-size: 11px;
    color: #e8cbd5;
    margin-top: 7px;
    font-weight: normal;
}

.sidebar a {
    display: block;
    color: #f5e8ed;
    text-decoration: none;
    padding: 14px;
    margin-top: 10px;
    border-radius: 8px;
    font-size: 13px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #d7a0b2;
    color: #59283c;
}

.main {
    margin-left: 245px;
    padding: 35px;
    max-width: 1500px;
}

.header h1 {
    color: #71364d;
    font-size: 25px;
    margin: 0;
}

.header p {
    color: #a28b96;
    font-size: 13px;
    margin-bottom: 28px;
}

.card {
    background: white;
    border: 1px solid #f0dce4;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px #74364e0c;
}

.card h2 {
    color: #71364d;
    font-size: 18px;
    margin-top: 0;
    margin-bottom: 20px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin: 13px 0 7px;
    color: #654958;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e8d3dc;
    border-radius: 8px;
    outline: none;
    font-size: 13px;
}

input:focus {
    border-color: #b36d87;
    box-shadow: 0 0 0 3px #f5e4eb;
}

button, .btn {
    display: inline-block;
    border: none;
    border-radius: 8px;
    padding: 11px 16px;
    cursor: pointer;
    font-weight: bold;
    font-size: 12px;
    text-decoration: none;
}

.btn-simpan {
    background: #88445e;
    color: white;
    margin-top: 18px;
}

.btn-edit {
    background: #f5e4eb;
    color: #88445e;
}

.btn-hapus {
    background: #fce8eb;
    color: #b43e56;
}

.btn-kembali {
    background: #eee2e7;
    color: #71364d;
}

button:hover, .btn:hover {
    opacity: .8;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

th, td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #f1e6eb;
    font-size: 12px;
}

th {
    background: #f8edf1;
    color: #82445b;
}

td {
    color: #685660;
}

.alert {
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
}

.success {
    background: #e9f7ef;
    color: #267348;
}

.error {
    background: #fce8eb;
    color: #a33149;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.form-grid .full {
    grid-column: 1 / -1;
}

@media(max-width: 800px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 20px 14px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        PAYROLL APP
        <span>Employee Management</span>
    </div>

    <a href="index.php">Dashboard</a>
    <a href="index.php#karyawan">Data Karyawan</a>
    <a href="index.php#penggajian">Proses Penggajian</a>
    <a href="index.php#riwayat">Riwayat Gaji</a>
    <a href="kelola_jabatan.php" class="active">Kelola Jabatan & Gaji</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Kelola Jabatan & Gaji</h1>
        <p>Tambah jabatan baru dan atur gaji karyawan dengan mudah.</p>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert <?= e($jenisPesan) ?>">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <h2>
            <?= $editData ? "Edit Jabatan" : "Tambah Jabatan Baru" ?>
        </h2>

        <form method="POST" action="kelola_jabatan.php">

            <input type="hidden" name="aksi"
                value="<?= $editData ? "edit" : "tambah" ?>">

            <?php if ($editData): ?>
                <input type="hidden" name="id"
                    value="<?= (int)$editData["id"] ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div class="full">
                    <label>Nama Jabatan</label>
                    <input type="text" name="nama_jabatan"
                        placeholder="Contoh: Staff IT"
                        value="<?= e($editData["nama_jabatan"] ?? "") ?>"
                        required>
                </div>

                <div>
                    <label>Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok"
                        min="0" step="1"
                        placeholder="Contoh: 5000000"
                        value="<?= e($editData["gaji_pokok"] ?? "") ?>"
                        required>
                </div>

                <div>
                    <label>Tunjangan (Rp)</label>
                    <input type="number" name="tunjangan"
                        min="0" step="1"
                        placeholder="Contoh: 750000"
                        value="<?= e($editData["tunjangan"] ?? "") ?>"
                        required>
                </div>

            </div>

            <button type="submit" class="btn-simpan">
                <?= $editData ? "Simpan Perubahan" : "Tambah Jabatan" ?>
            </button>

            <?php if ($editData): ?>
                <a href="kelola_jabatan.php" class="btn btn-kembali">
                    Batal
                </a>
            <?php endif; ?>

        </form>

    </section>

    <section class="card">

        <h2>Daftar Jabatan dan Gaji</h2>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; ?>

                <?php while ($j = $dataJabatan->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($j["nama_jabatan"]) ?></td>
                        <td><?= rupiah($j["gaji_pokok"]) ?></td>
                        <td><?= rupiah($j["tunjangan"]) ?></td>
                        <td>
                            <a class="btn btn-edit"
                                href="kelola_jabatan.php?edit=<?= (int)$j["id"] ?>">
                                Edit
                            </a>

                            <form method="POST"
                                action="kelola_jabatan.php"
                                style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')">

                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id"
                                    value="<?= (int)$j["id"] ?>">

                                <button type="submit" class="btn-hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>

    </section>

</main>

</body>
</html>
