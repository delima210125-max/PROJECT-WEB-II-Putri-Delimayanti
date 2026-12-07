
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "koneksi.php";

// PROSES KELOLA JABATAN
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // TAMBAH JABATAN
    if (isset($_POST["tambah_jabatan"])) {
        $nama = trim($_POST["nama_jabatan"]);
        $gaji = (int) $_POST["gaji_pokok"];
        $tunjangan = (int) $_POST["tunjangan"];

        if ($nama !== "" && $gaji >= 0 && $tunjangan >= 0) {

            $cek = $conn->prepare(
                "SELECT id FROM jabatan WHERE nama_jabatan = ?"
            );
            $cek->bind_param("s", $nama);
            $cek->execute();
            $sudahAda = $cek->get_result()->num_rows > 0;
            $cek->close();

            if (!$sudahAda) {
                $stmt = $conn->prepare(
                    "INSERT INTO jabatan
                    (nama_jabatan, gaji_pokok, tunjangan)
                    VALUES (?, ?, ?)"
                );

                $stmt->bind_param("sii", $nama, $gaji, $tunjangan);
                $stmt->execute();
                $stmt->close();
            }
        }

        header("Location: index.php#jabatan");
        exit;
    }

    // EDIT GAJI DAN TUNJANGAN
    if (isset($_POST["edit_jabatan"])) {
        $id = (int) $_POST["id"];
        $gaji = (int) $_POST["gaji_pokok"];
        $tunjangan = (int) $_POST["tunjangan"];

        if ($id > 0 && $gaji >= 0 && $tunjangan >= 0) {
            $stmt = $conn->prepare(
                "UPDATE jabatan
                 SET gaji_pokok = ?, tunjangan = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("iii", $gaji, $tunjangan, $id);
            $stmt->execute();
            $stmt->close();
        }

        header("Location: index.php#jabatan");
        exit;
    }

    // HAPUS JABATAN
    if (isset($_POST["hapus_jabatan"])) {
        $id = (int) $_POST["id"];

        $stmt = $conn->prepare(
            "SELECT nama_jabatan FROM jabatan WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($data) {
            $nama = $data["nama_jabatan"];

            $cek = $conn->prepare(
                "SELECT COUNT(*) AS total
                 FROM karyawan WHERE jabatan = ?"
            );
            $cek->bind_param("s", $nama);
            $cek->execute();
            $jumlah = $cek->get_result()->fetch_assoc()["total"];
            $cek->close();

            // Jabatan hanya bisa dihapus jika belum digunakan
            if ($jumlah == 0) {
                $hapus = $conn->prepare(
                    "DELETE FROM jabatan WHERE id = ?"
                );
                $hapus->bind_param("i", $id);
                $hapus->execute();
                $hapus->close();
            }
        }

        header("Location: index.php#jabatan");
        exit;
    }
}

// FORMAT RUPIAH
if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}

// MENGAMAN KELUARAN HTML
if (!function_exists('e')) {
    function e($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

// DATA JABATAN
$dataJabatan = $conn->query(
    "SELECT * FROM jabatan ORDER BY id ASC"
);

if (!$dataJabatan) {
    exit("Gagal mengambil data jabatan: " . $conn->error);
}

$daftarJabatan = [];

while ($j = $dataJabatan->fetch_assoc()) {
    $daftarJabatan[] = $j;
}

// DATA KARYAWAN
$dataKaryawan = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

if (!$dataKaryawan) {
    exit("Gagal mengambil data karyawan: " . $conn->error);
}

$daftarKaryawan = [];

while ($k = $dataKaryawan->fetch_assoc()) {
    $daftarKaryawan[] = $k;
}

// RIWAYAT PENGGAJIAN
$riwayat = $conn->query(
    "SELECT p.*, k.nik, k.nama, k.jabatan
     FROM penggajian p
     LEFT JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);

if (!$riwayat) {
    exit("Gagal mengambil riwayat penggajian: " . $conn->error);
}

// RINGKASAN DASHBOARD
$totalKaryawan = $conn->query(
    "SELECT COUNT(*) AS total FROM karyawan"
)->fetch_assoc()['total'];

$totalTransaksi = $conn->query(
    "SELECT COUNT(*) AS total FROM penggajian"
)->fetch_assoc()['total'];

$totalGaji = $conn->query(
    "SELECT COALESCE(SUM(gaji_bersih), 0) AS total
     FROM penggajian"
)->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PAYROLL APP - Sistem Penggajian</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #fff7fa;
            color: #492b38;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #572638, #78384f);
            padding: 28px 18px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .brand h2 {
            font-size: 25px;
            letter-spacing: 2px;
        }

        .brand p {
            font-size: 11px;
            color: #f5dce5;
            margin-top: 7px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #f8e8ee;
            padding: 14px 15px;
            margin-bottom: 9px;
            border-radius: 10px;
            font-size: 14px;
            transition: .3s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.18);
            color: white;
            padding-left: 22px;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar h1 {
            color: #71364e;
            font-size: 27px;
        }

        .topbar p {
            color: #997482;
            margin-top: 5px;
            font-size: 13px;
        }

        .edition {
            background: #f5dce5;
            color: #78384f;
            padding: 10px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .welcome {
            background: linear-gradient(120deg, #78384f, #b66c87);
            padding: 30px;
            border-radius: 18px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(120,56,79,.15);
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 14px;
            color: #fceaf0;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border: 1px solid #f1dce4;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 4px 15px rgba(90,40,60,.05);
        }

        .summary-card p {
            font-size: 13px;
            color: #967584;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #78384f;
            font-size: 24px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            border: 1px solid #f1dce4;
            box-shadow: 0 4px 15px rgba(90,40,60,.05);
            scroll-margin-top: 20px;
        }

        .card h2 {
            color: #71364e;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .card-desc {
            color: #a18490;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #704253;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ead2dc;
            border-radius: 9px;
            outline: none;
            background: #fffafd;
            color: #573343;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #b66c87;
            box-shadow: 0 0 0 3px #f8e8ee;
        }

        .form-group input[readonly] {
            background: #f8edf1;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 12px 22px;
            border-radius: 9px;
            background: #78384f;
            color: white;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn:hover {
            background: #a45170;
        }

        .btn-hapus {
            background: #b94d68;
        }

        .btn-hapus:hover {
            background: #963650;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f8e8ee;
            color: #71364e;
            padding: 14px 12px;
            font-size: 12px;
            text-align: left;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f3e5eb;
            font-size: 13px;
            color: #654454;
        }

        tr:hover td {
            background: #fffafd;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #f8e8ee;
            color: #78384f;
            font-size: 11px;
            font-weight: bold;
        }

        .job-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .job-item {
            padding: 18px;
            border-radius: 12px;
            background: #fff7fa;
            border: 1px solid #f1dce4;
        }

        .job-item h3 {
            color: #78384f;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .job-item p {
            color: #947482;
            font-size: 12px;
            margin-top: 6px;
        }

        .job-item .form-group {
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .job-item .btn {
            width: 100%;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: #a18490;
            padding: 20px;
            font-size: 12px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .job-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .form-grid,
            .job-grid {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <h2>PAYROLL APP</h2>
        <p>SISTEM INFORMASI PENGGAJIAN</p>
    </div>

    <nav class="menu">
        <a href="#dashboard">Dashboard</a>
        <a href="#karyawan">Data Karyawan</a>
        <a href="#penggajian">Proses Penggajian</a>
        <a href="#riwayat">Riwayat Gaji</a>
        <a href="#jabatan">Kelola Jabatan & Gaji</a>
    </nav>

</aside>

<!-- KONTEN UTAMA -->
<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p>Sistem Informasi Penggajian Karyawan Sederhana</p>
        </div>

        <div class="edition">
            ROSE PINK EDITION
        </div>
    </div>

    <!-- DASHBOARD -->
    <section id="dashboard">

        <div class="welcome">
            <h2>Selamat Datang di PAYROLL APP</h2>
            <p>Kelola data karyawan dan penggajian dengan lebih mudah, cepat, dan teratur.</p>
        </div>

        <div class="summary">

            <div class="summary-card">
                <p>Total Karyawan</p>
                <h2><?= e($totalKaryawan) ?></h2>
            </div>

            <div class="summary-card">
                <p>Total Transaksi Penggajian</p>
                <h2><?= e($totalTransaksi) ?></h2>
            </div>

            <div class="summary-card">
                <p>Total Gaji Dibayarkan</p>
                <h2><?= rupiah($totalGaji) ?></h2>
            </div>

        </div>

    </section>

    <!-- TAMBAH KARYAWAN -->
    <section class="card" id="tambah-karyawan">

        <h2>Tambah Karyawan</h2>
        <p class="card-desc">Masukkan informasi karyawan baru ke dalam sistem.</p>

        <form action="tambah_karyawan.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Karyawan</label>
                    <input type="text" name="nama" placeholder="Masukkan nama karyawan" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <select name="jabatan" id="jabatanKaryawan" required>
                        <option value="">-- Pilih Jabatan --</option>

                        <?php foreach ($daftarJabatan as $j): ?>
                            <option value="<?= e($j['nama_jabatan']) ?>">
                                <?= e($j['nama_jabatan']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Gaji Pokok (Rp)</label>
                    <input type="text" id="gajiKaryawan" readonly placeholder="Otomatis berdasarkan jabatan">
                </div>

                <div class="form-group">
                    <label>Tunjangan (Rp)</label>
                    <input type="text" id="tunjanganKaryawan" readonly placeholder="Otomatis berdasarkan jabatan">
                </div>

            </div>

            <button type="submit" class="btn">+ Tambah Karyawan</button>

        </form>

    </section>

    <!-- DATA KARYAWAN -->
    <section class="card" id="karyawan">

        <h2>Data Karyawan</h2>
        <p class="card-desc">Daftar seluruh karyawan yang terdaftar dalam sistem.</p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Induk (NIK)</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($daftarKaryawan) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($daftarKaryawan as $k): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge"><?= e($k['nik'] ?? '-') ?></span></td>
                                <td><?= e($k['nama']) ?></td>
                                <td><?= e($k['jabatan']) ?></td>
                                <td><?= rupiah($k['gaji_pokok']) ?></td>
                                <td><?= rupiah($k['tunjangan']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">Belum ada data karyawan.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

    <!-- PROSES PENGGAJIAN -->
    <section class="card" id="penggajian">

        <h2>Proses Penggajian</h2>
        <p class="card-desc">Pilih karyawan dan masukkan potongan gaji untuk memproses penggajian.</p>

        <form action="proses_gaji.php" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Karyawan</label>

                    <select name="karyawan_id" required>
                        <option value="">-- Pilih Karyawan --</option>

                        <?php foreach ($daftarKaryawan as $k): ?>
                            <option value="<?= e($k['id']) ?>">
                                <?= e($k['nik']) ?> - <?= e($k['nama']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Penggajian</label>
                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label>Potongan Gaji (Rp)</label>
                    <input type="number" name="potongan" min="0" value="0" required>
                </div>

            </div>

            <button type="submit" class="btn">Proses Penggajian</button>

        </form>

    </section>

    <!-- RIWAYAT GAJI -->
    <section class="card" id="riwayat">

        <h2>Riwayat Gaji</h2>
        <p class="card-desc">Catatan transaksi penggajian karyawan.</p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($riwayat->num_rows > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($p = $riwayat->fetch_assoc()): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($p['tanggal']) ?></td>
                                <td><?= e($p['nik'] ?? '-') ?></td>
                                <td><?= e($p['nama'] ?? '-') ?></td>
                                <td><?= e($p['jabatan'] ?? '-') ?></td>
                                <td><?= rupiah($p['gaji_pokok']) ?></td>
                                <td><?= rupiah($p['tunjangan']) ?></td>
                                <td><?= rupiah($p['potongan']) ?></td>
                                <td><strong><?= rupiah($p['gaji_bersih']) ?></strong></td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9">Belum ada riwayat penggajian.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

    <!-- KELOLA JABATAN -->
    <section class="card" id="jabatan">

        <h2>Kelola Jabatan & Gaji</h2>
        <p class="card-desc">
            Tambah jabatan baru, edit gaji, dan hapus jabatan yang tidak digunakan.
        </p>

        <!-- TAMBAH JABATAN -->
        <h3 style="color:#78384f; margin-bottom:15px;">
            + Tambah Jabatan Baru
        </h3>

        <form method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Jabatan</label>
                    <input type="text" name="nama_jabatan"
                           placeholder="Masukkan nama jabatan" required>
                </div>

                <div class="form-group">
                    <label>Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok"
                           min="0" placeholder="Masukkan gaji pokok" required>
                </div>

                <div class="form-group">
                    <label>Tunjangan (Rp)</label>
                    <input type="number" name="tunjangan"
                           min="0" placeholder="Masukkan tunjangan" required>
                </div>

            </div>

            <button type="submit" name="tambah_jabatan" class="btn">
                + Tambah Jabatan
            </button>

        </form>

        <hr style="border:0; border-top:1px solid #f1dce4; margin:25px 0;">

        <!-- DAFTAR JABATAN -->
        <h3 style="color:#78384f; margin-bottom:18px;">
            Daftar Jabatan dan Gaji
        </h3>

        <div class="job-grid">

            <?php foreach ($daftarJabatan as $j): ?>

                <div class="job-item">

                    <h3><?= e($j['nama_jabatan']) ?></h3>

                    <!-- EDIT GAJI -->
                    <form method="POST">

                        <input type="hidden" name="id"
                               value="<?= e($j['id']) ?>">

                        <div class="form-group">
                            <label>Gaji Pokok (Rp)</label>
                            <input type="number" name="gaji_pokok"
                                   value="<?= e($j['gaji_pokok']) ?>"
                                   min="0" required>
                        </div>

                        <div class="form-group">
                            <label>Tunjangan (Rp)</label>
                            <input type="number" name="tunjangan"
                                   value="<?= e($j['tunjangan']) ?>"
                                   min="0" required>
                        </div>

                        <button type="submit" name="edit_jabatan" class="btn">
                            Simpan Perubahan
                        </button>

                    </form>

                    <!-- HAPUS JABATAN -->
                    <form method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')"
                          style="margin-top:10px;">

                        <input type="hidden" name="id"
                               value="<?= e($j['id']) ?>">

                        <button type="submit" name="hapus_jabatan"
                                class="btn btn-hapus">
                            Hapus Jabatan
                        </button>

                    </form>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <div class="footer">
        PAYROLL APP &copy; <?= date('Y') ?> | Sistem Informasi Penggajian Karyawan
    </div>

</main>

<script>
    // DATA GAJI BERDASARKAN JABATAN
    const dataJabatan = <?= json_encode($daftarJabatan) ?>;

    const pilihJabatan = document.getElementById('jabatanKaryawan');
    const inputGaji = document.getElementById('gajiKaryawan');
    const inputTunjangan = document.getElementById('tunjanganKaryawan');

    pilihJabatan.addEventListener('change', function () {

        const jabatanDipilih = this.value;

        const data = dataJabatan.find(function(item) {
            return item.nama_jabatan === jabatanDipilih;
        });

        if (data) {
            inputGaji.value = Number(data.gaji_pokok).toLocaleString('id-ID');
            inputTunjangan.value = Number(data.tunjangan).toLocaleString('id-ID');
        } else {
            inputGaji.value = '';
            inputTunjangan.value = '';
        }

    });
</script>

</body>
</html>
