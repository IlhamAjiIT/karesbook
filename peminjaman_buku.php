<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id   = (int) $_SESSION["user_id"];
$user_nama = $_SESSION["user_nama"] ?? "Pengguna";

$error          = "";
$sukses         = "";
$judul_buku     = "";
$penulis        = "";
$tanggal_pinjam = date("Y-m-d");
$tanggal_kembali = date("Y-m-d", strtotime("+7 days"));
$catatan        = "";
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["judul"]) && trim($_GET["judul"]) !== "") {
        $judul_buku = trim($_GET["judul"]);
    }
    if (isset($_GET["penulis"]) && trim($_GET["penulis"]) !== "") {
        $penulis = trim($_GET["penulis"]);
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul_buku      = trim($_POST["judul_buku"] ?? "");
    $penulis         = trim($_POST["penulis"] ?? "");
    $tanggal_pinjam  = $_POST["tanggal_pinjam"] ?? "";
    $tanggal_kembali = $_POST["tanggal_kembali"] ?? "";
    $catatan         = trim($_POST["catatan"] ?? "");

    if ($judul_buku === "" || $tanggal_pinjam === "" || $tanggal_kembali === "") {
        $error = "Judul buku, tanggal pinjam, dan tanggal kembali wajib diisi.";
    } elseif ($tanggal_kembali < $tanggal_pinjam) {
        $error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO peminjaman_buku (user_id, judul_buku, penulis, tanggal_pinjam, tanggal_kembali, catatan) VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "isssss",
            $user_id,
            $judul_buku,
            $penulis,
            $tanggal_pinjam,
            $tanggal_kembali,
            $catatan
        );

        if (mysqli_stmt_execute($stmt)) {
            $sukses          = "Pengajuan peminjaman buku berhasil dikirim!";
            $judul_buku      = "";
            $penulis         = "";
            $catatan         = "";
            $tanggal_pinjam  = date("Y-m-d");
            $tanggal_kembali = date("Y-m-d", strtotime("+7 days"));
        } else {
            $error = "Gagal menyimpan pengajuan peminjaman ke database.";
        }

        mysqli_stmt_close($stmt);
    }
}

$riwayat = [];
$list_stmt = mysqli_prepare(
    $conn,
    "SELECT id, judul_buku, penulis, tanggal_pinjam, tanggal_kembali, catatan, status, created_at
     FROM peminjaman_buku
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
mysqli_stmt_bind_param($list_stmt, "i", $user_id);
mysqli_stmt_execute($list_stmt);
$res = mysqli_stmt_get_result($list_stmt);
while ($row = mysqli_fetch_assoc($res)) {
    $riwayat[] = $row;
}
mysqli_stmt_close($list_stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajukan Peminjaman Buku - Karesbook</title>
<style>
:root {
    --navy: #17245f;
    --blue: #2446a8;
    --sky: #3479b9;
    --bg: #f5f7fc;
    --ink: #172033;
    --muted: #667085;
    --line: #e6eaf1;
    --soft-blue: #eef4ff;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: var(--bg);
    color: var(--ink);
}

.topbar {
    background: #ffffff;
    border-bottom: 1px solid var(--line);
}

.topbar-inner {
    max-width: 1120px;
    margin: auto;
    padding: 14px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    color: var(--navy);
    text-decoration: none;
    font-weight: bold;
    font-size: 18px;
}

.brand small {
    font-size: 11px;
    color: var(--muted);
    letter-spacing: 0.6px;
}

.logo {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: var(--navy);
    color: #ffffff;
    display: grid;
    place-items: center;
    font-size: 20px;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
}

.nav-actions a {
    text-decoration: none;
    font-weight: bold;
    padding: 8px 14px;
    border-radius: 10px;
}

.btn-back {
    background: var(--soft-blue);
    color: var(--blue);
}

.btn-logout {
    background: #ffffff;
    color: var(--navy);
    border: 1px solid #c9dafc;
}

.container {
    max-width: 1120px;
    margin: 28px auto;
    padding: 0 22px 40px;
    display: grid;
    gap: 24px;
}

.card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 18px;
    padding: 26px;
    box-shadow: 0 10px 28px rgba(21, 36, 90, 0.06);
}

.card h1, .card h2 {
    margin: 0 0 6px;
    color: var(--navy);
}

.card h1 {
    font-size: 24px;
}

.card h2 {
    font-size: 19px;
}

.subtitle {
    margin: 0 0 20px;
    color: var(--muted);
    font-size: 14px;
}

.alert-error {
    background: #fff2f2;
    border: 1px solid #f5c2c7;
    color: #9b1c1c;
    padding: 11px 14px;
    border-radius: 11px;
    font-size: 13px;
    margin-bottom: 16px;
}

.alert-success {
    background: #eefaf3;
    border: 1px solid #b7ebc9;
    color: #166534;
    padding: 11px 14px;
    border-radius: 11px;
    font-size: 13px;
    margin-bottom: 16px;
}

.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.field {
    margin-bottom: 15px;
}

.field label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    color: var(--navy);
    margin-bottom: 6px;
}

.field input, .field textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #d5deee;
    border-radius: 11px;
    font-size: 14px;
    font-family: inherit;
    color: var(--ink);
    background: #fbfcff;
    outline: none;
}

.field input:focus, .field textarea:focus {
    background: #ffffff;
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(36, 70, 168, 0.14);
}

.btn-submit {
    border: none;
    border-radius: 12px;
    padding: 12px 22px;
    background: linear-gradient(120deg, #17245f, #2446a8 70%, #3479b9);
    color: #ffffff;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(36, 70, 168, 0.22);
}

.btn-submit:hover {
    filter: brightness(1.05);
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

th, td {
    padding: 11px 12px;
    text-align: left;
    border-bottom: 1px solid var(--line);
}

th {
    background: #f8faff;
    color: var(--navy);
    font-weight: bold;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: bold;
    background: var(--soft-blue);
    color: var(--blue);
}

@media (max-width: 680px) {
    .grid-2 {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">
            <span class="logo">📚</span>
            <span>
                KARESBOOK<br>
                <small>PUSAT INFORMASI</small>
            </span>
        </a>
        <div class="nav-actions">
            <span>Halo, <strong><?= htmlspecialchars($user_nama, ENT_QUOTES, "UTF-8") ?></strong></span>
            <a href="index.php" class="btn-back">← Beranda</a>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </div>
</header>

<main class="container">
    <section class="card">
        <h1>Ajukan Peminjaman Buku</h1>
        <p class="subtitle">Isi detail buku dan rencana tanggal peminjaman untuk akunmu.</p>

        <?php if ($error !== ""): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>

        <?php if ($sukses !== ""): ?>
            <div class="alert-success"><?= htmlspecialchars($sukses, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>

        <form method="POST" action="peminjaman_buku.php">
            <div class="grid-2">
                <div class="field">
                    <label for="judul_buku">Judul Buku</label>
                    <input
                        type="text"
                        id="judul_buku"
                        name="judul_buku"
                        placeholder="Contoh: Pemrograman Web PHP & MySQL"
                        value="<?= htmlspecialchars($judul_buku, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label for="penulis">Penulis (Opsional)</label>
                    <input
                        type="text"
                        id="penulis"
                        name="penulis"
                        placeholder="Nama penulis buku"
                        value="<?= htmlspecialchars($penulis, ENT_QUOTES, "UTF-8") ?>"
                    >
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input
                        type="date"
                        id="tanggal_pinjam"
                        name="tanggal_pinjam"
                        value="<?= htmlspecialchars($tanggal_pinjam, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label for="tanggal_kembali">Tanggal Kembali</label>
                    <input
                        type="date"
                        id="tanggal_kembali"
                        name="tanggal_kembali"
                        value="<?= htmlspecialchars($tanggal_kembali, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >
                </div>
            </div>

            <div class="field">
                <label for="catatan">Catatan Tambahan (Opsional)</label>
                <input
                    type="text"
                    id="catatan"
                    name="catatan"
                    placeholder="Misalnya: keperluan referensi tugas akhir"
                    value="<?= htmlspecialchars($catatan, ENT_QUOTES, "UTF-8") ?>"
                >
            </div>

            <button type="submit" class="btn-submit">Kirim Pengajuan</button>
        </form>
    </section>

    <section class="card">
        <h2>Riwayat Peminjaman Saya</h2>
        <p class="subtitle">Daftar pengajuan peminjaman buku yang tercatat pada akunmu.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($riwayat) === 0): ?>
                        <tr>
                            <td colspan="6">Belum ada pengajuan peminjaman buku.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayat as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($item["judul_buku"], ENT_QUOTES, "UTF-8") ?></strong></td>
                                <td><?= htmlspecialchars($item["penulis"] ?: "-", ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($item["tanggal_pinjam"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($item["tanggal_kembali"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><span class="badge"><?= htmlspecialchars($item["status"], ENT_QUOTES, "UTF-8") ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>