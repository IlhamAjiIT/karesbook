<?php
session_start();
require_once "../koneksi.php";

// Hanya akun dengan role pustakawan yang boleh membuka dashboard.
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

if (($_SESSION["user_role"] ?? "") !== "pustakawan") {
    http_response_code(403);
    exit("Akses ditolak. Halaman ini hanya untuk administrator/pustakawan.");
}

$admin_nama = $_SESSION["user_nama"] ?? "Administrator";
$error = "";
$sukses = "";

// Token untuk melindungi aksi perubahan status.
if (empty($_SESSION["csrf_admin"])) {
    $_SESSION["csrf_admin"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $status_baru = $_POST["status"] ?? "";

    if (!hash_equals($_SESSION["csrf_admin"], $token)) {
        $error = "Permintaan tidak valid. Muat ulang halaman lalu coba lagi.";
    } elseif (!$id || !in_array($status_baru, ["Disetujui", "Ditolak"], true)) {
        $error = "Data perubahan status tidak valid.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE peminjaman_buku SET status = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "si", $status_baru, $id);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) >= 0) {
            $sukses = "Status pengajuan berhasil diperbarui.";
        } else {
            $error = "Status pengajuan gagal diperbarui.";
        }
        mysqli_stmt_close($stmt);
    }
}

$filter = $_GET["status"] ?? "Semua";
$allowed_filters = ["Semua", "Menunggu", "Disetujui", "Ditolak"];
if (!in_array($filter, $allowed_filters, true)) {
    $filter = "Semua";
}

// Statistik ringkas.
$stats = ["total" => 0, "menunggu" => 0, "disetujui" => 0, "ditolak" => 0];
$stats_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total,
        SUM(status = 'Menunggu') AS menunggu,
        SUM(status = 'Disetujui') AS disetujui,
        SUM(status = 'Ditolak') AS ditolak
     FROM peminjaman_buku"
);
if ($stats_result) {
    $stats = mysqli_fetch_assoc($stats_result) ?: $stats;
}

// Ambil semua pengajuan beserta nama dan email pemohon.
$sql = "SELECT p.id, p.judul_buku, p.penulis, p.tanggal_pinjam,
               p.tanggal_kembali, p.catatan, p.status, p.created_at,
               u.nama_lengkap, u.email
        FROM peminjaman_buku p
        INNER JOIN users u ON u.id = p.user_id";

if ($filter !== "Semua") {
    $sql .= " WHERE p.status = ?";
}
$sql .= " ORDER BY p.created_at DESC";

if ($filter !== "Semua") {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $filter);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

$pengajuan = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pengajuan[] = $row;
    }
}
if (isset($stmt) && $filter !== "Semua") {
    mysqli_stmt_close($stmt);
}

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Administrator - Karesbook</title>
<style>
:root{--navy:#17245f;--blue:#2446a8;--bg:#f5f7fc;--ink:#172033;--muted:#667085;--line:#e6eaf1}
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:var(--bg);color:var(--ink)}
.topbar{background:#fff;border-bottom:1px solid var(--line)}
.topbar-inner{max-width:1200px;margin:auto;padding:16px 22px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}
.brand{font-weight:bold;color:var(--navy);font-size:19px;text-decoration:none}
.brand small{display:block;color:var(--muted);font-size:11px;letter-spacing:.7px}
.navlinks{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.navlinks a{padding:9px 13px;border-radius:9px;text-decoration:none;font-size:13px;font-weight:bold;background:#eef4ff;color:var(--blue)}
.navlinks a.logout{background:#fff;border:1px solid #d5deee;color:var(--navy)}
.container{max-width:1200px;margin:30px auto;padding:0 22px 50px}
.heading{display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap;margin-bottom:22px}
h1{color:var(--navy);margin:0 0 5px;font-size:27px}
.muted{color:var(--muted);font-size:14px;margin:0}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:22px}
.stat,.panel{background:#fff;border:1px solid var(--line);border-radius:15px;padding:19px;box-shadow:0 8px 24px rgba(23,36,95,.04)}
.stat span{display:block;color:var(--muted);font-size:13px}
.stat strong{display:block;font-size:28px;color:var(--blue);margin-top:7px}
.panel h2{font-size:19px;color:var(--navy);margin:0 0 15px}
.alert{padding:12px 15px;border-radius:10px;margin-bottom:16px;font-size:14px}
.error{background:#fff2f2;color:#9b1c1c;border:1px solid #f5c2c7}
.success{background:#eefaf3;color:#166534;border:1px solid #b7ebc9}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.filters a{padding:8px 12px;border:1px solid #d5deee;border-radius:9px;background:#fff;text-decoration:none;color:var(--blue);font-size:13px;font-weight:bold}
.filters a.active{background:var(--blue);color:#fff;border-color:var(--blue)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:950px;font-size:13px}
th,td{padding:12px 10px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
th{background:#f8faff;color:var(--navy)}
.status{display:inline-block;border-radius:20px;padding:5px 9px;font-size:11px;font-weight:bold;background:#fff4db;color:#8a5a00}
.status.ok{background:#eaf8ef;color:#167044}
.status.no{background:#fff0f0;color:#a12626}
.actions{display:flex;gap:6px;flex-wrap:wrap}
.actions form{margin:0}
.actions button{border:0;border-radius:7px;padding:7px 9px;font-size:11px;font-weight:bold;cursor:pointer}
.approve{background:#eaf8ef;color:#167044}
.reject{background:#fff0f0;color:#a12626}
.empty{text-align:center;color:var(--muted);padding:25px}
@media(max-width:800px){.stats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:480px){.stats{grid-template-columns:1fr 1fr}.container{padding-left:14px;padding-right:14px}.stat{padding:14px}.stat strong{font-size:23px}}
</style>
</head>
<body>
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="../index.php">KARESBOOK<small>DASHBOARD ADMINISTRATOR</small></a>
    <div class="navlinks">
      <span>Halo, <strong><?= e($admin_nama) ?></strong></span>
      <a href="../index.php">Lihat Website</a>
      <a class="logout" href="../logout.php">Keluar</a>
    </div>
  </div>
</header>

<main class="container">
  <div class="heading">
    <div>
      <h1>Dashboard Peminjaman</h1>
      <p class="muted">Pantau dan kelola pengajuan peminjaman buku anggota Karesbook.</p>
    </div>
  </div>

  <?php if ($error !== ""): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <?php if ($sukses !== ""): ?><div class="alert success"><?= e($sukses) ?></div><?php endif; ?>

  <section class="stats">
    <div class="stat"><span>Total Pengajuan</span><strong><?= (int)$stats["total"] ?></strong></div>
    <div class="stat"><span>Menunggu</span><strong><?= (int)$stats["menunggu"] ?></strong></div>
    <div class="stat"><span>Disetujui</span><strong><?= (int)$stats["disetujui"] ?></strong></div>
    <div class="stat"><span>Ditolak</span><strong><?= (int)$stats["ditolak"] ?></strong></div>
  </section>

  <section class="panel">
    <h2>Daftar Pengajuan Anggota</h2>
    <nav class="filters">
      <?php foreach ($allowed_filters as $item): ?>
        <a class="<?= $filter === $item ? "active" : "" ?>"
           href="dashboard.php?status=<?= urlencode($item) ?>"><?= e($item) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No.</th><th>Nama Anggota</th><th>Email</th><th>Judul Buku</th>
            <th>Penulis</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th>
            <th>Catatan</th><th>Status</th><th>Tindakan</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$pengajuan): ?>
          <tr><td colspan="10" class="empty">Belum ada pengajuan pada kategori ini.</td></tr>
        <?php else: ?>
          <?php foreach ($pengajuan as $i => $p): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><strong><?= e($p["nama_lengkap"]) ?></strong></td>
              <td><?= e($p["email"]) ?></td>
              <td><?= e($p["judul_buku"]) ?></td>
              <td><?= e($p["penulis"] ?: "-") ?></td>
              <td><?= e($p["tanggal_pinjam"]) ?></td>
              <td><?= e($p["tanggal_kembali"]) ?></td>
              <td><?= e($p["catatan"] ?: "-") ?></td>
              <td>
                <?php
                  $status_class = $p["status"] === "Disetujui" ? "ok" :
                                  ($p["status"] === "Ditolak" ? "no" : "");
                ?>
                <span class="status <?= $status_class ?>"><?= e($p["status"]) ?></span>
              </td>
              <td>
                <?php if ($p["status"] === "Menunggu"): ?>
                  <div class="actions">
                    <form method="post">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_admin"]) ?>">
                      <input type="hidden" name="id" value="<?= (int)$p["id"] ?>">
                      <input type="hidden" name="status" value="Disetujui">
                      <button class="approve" type="submit">Setujui</button>
                    </form>
                    <form method="post">
                      <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_admin"]) ?>">
                      <input type="hidden" name="id" value="<?= (int)$p["id"] ?>">
                      <input type="hidden" name="status" value="Ditolak">
                      <button class="reject" type="submit">Tolak</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span class="muted">Selesai diproses</span>
                <?php endif; ?>
              </td>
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
