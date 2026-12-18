<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION["user_id"])) {
    header("Location: Karesbook.html");
    exit;
}

$error = "";
$sukses = "";
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = trim($_POST["nama_lengkap"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $password  = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi_password"] ?? "";

    if ($nama === "" || $email === "" || $password === "" || $konfirmasi === "") {
        $error = "Semua kolom wajib diisi terlebih dahulu.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email belum sesuai, cek kembali ya.";
    } elseif (strlen($password) < 6) {
        $error = "Kata sandi minimal 6 karakter agar lebih aman.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi kata sandi tidak cocok.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $hasil_cek = mysqli_stmt_get_result($cek);

        if (mysqli_fetch_assoc($hasil_cek)) {
            $error = "Email tersebut sudah terdaftar. Silakan gunakan email lain atau masuk.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "anggota";

            $simpan = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama_lengkap, email, password, role) VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($simpan, "ssss", $nama, $email, $hash, $role);

            if (mysqli_stmt_execute($simpan)) {
                $sukses = "Akun berhasil dibuat! Sekarang kamu bisa masuk ke Karesbook.";
                $nama = "";
                $email = "";
            } else {
                $error = "Terjadi kendala saat menyimpan akun. Coba lagi ya.";
            }

            mysqli_stmt_close($simpan);
        }

        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - Karesbook</title>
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
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background:
        radial-gradient(circle at 12% 15%, rgba(52, 121, 185, 0.14), transparent 36%),
        radial-gradient(circle at 88% 85%, rgba(36, 70, 168, 0.12), transparent 40%),
        var(--bg);
    color: var(--ink);
    display: flex;
    flex-direction: column;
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

.back-link {
    text-decoration: none;
    color: var(--blue);
    background: var(--soft-blue);
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: bold;
}

.back-link:hover {
    background: #dfeaff;
}

.reg-wrap {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 36px 20px;
}

.reg-card {
    width: 100%;
    max-width: 920px;
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    box-shadow: 0 14px 36px rgba(21, 36, 90, 0.08);
}

.reg-side {
    background: linear-gradient(145deg, #17245f, #2446a8 62%, #3479b9);
    color: #ffffff;
    padding: 36px 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.pill {
    display: inline-block;
    background: rgba(255, 255, 255, 0.16);
    color: #dff0ff;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 14px;
}

.reg-side h2 {
    margin: 0 0 10px;
    font-size: 26px;
    line-height: 1.25;
}

.reg-side p {
    margin: 0;
    font-size: 14px;
    color: #e2ebff;
    line-height: 1.6;
}

.side-note {
    margin-top: 28px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 12px;
    color: #cde3ff;
}

.reg-form-box {
    padding: 36px 34px;
}

.reg-form-box h1 {
    margin: 0 0 6px;
    font-size: 25px;
    color: var(--navy);
}

.subtitle {
    margin: 0 0 20px;
    font-size: 14px;
    color: var(--muted);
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

.alert-success a {
    color: #14532d;
    font-weight: bold;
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

.field input {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #d5deee;
    border-radius: 11px;
    font-size: 14px;
    color: var(--ink);
    background: #fbfcff;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.field input:focus {
    background: #ffffff;
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(36, 70, 168, 0.14);
}

.btn-register {
    width: 100%;
    margin-top: 6px;
    border: none;
    border-radius: 12px;
    padding: 13px 18px;
    background: linear-gradient(120deg, #17245f, #2446a8 70%, #3479b9);
    color: #ffffff;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(36, 70, 168, 0.24);
    transition: transform 0.15s ease, filter 0.2s ease;
}

.btn-register:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
}

.helper-footer {
    margin-top: 18px;
    font-size: 13px;
    color: var(--muted);
    text-align: center;
}

.helper-footer a {
    color: var(--blue);
    font-weight: bold;
    text-decoration: none;
}

@media (max-width: 760px) {
    .reg-card {
        grid-template-columns: 1fr;
    }

    .reg-side {
        padding: 26px 24px;
    }

    .reg-form-box {
        padding: 28px 22px;
    }
}
</style>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="Karesbook.html">
            <span class="logo">📚</span>
            <span>
                KARESBOOK<br>
                <small>PUSAT INFORMASI</small>
            </span>
        </a>
        <a class="back-link" href="Karesbook.html">← Kembali ke Beranda</a>
    </div>
</header>

<main class="reg-wrap">
    <div class="reg-card">
        <section class="reg-side">
            <div>
                <span class="pill">Keanggotaan Baru</span>
                <h2>Gabung dan jelajahi koleksi Karesbook</h2>
                <p>
                    Buat akun baru untuk mulai menggunakan layanan perpustakaan dan
                    mengakses informasi koleksi dengan mudah.
                </p>
            </div>
            <div class="side-note">
                Layanan Karesbook • Senin–Sabtu
            </div>
        </section>

        <section class="reg-form-box">
            <h1>Daftar Akun</h1>
            <p class="subtitle">Lengkapi data di bawah ini untuk membuat akun.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>

            <?php if ($sukses !== ""): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($sukses, ENT_QUOTES, "UTF-8") ?>
                    <a href="login.php">Masuk sekarang</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" novalidate>
                <div class="field">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        placeholder="Masukkan nama lengkap"
                        value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        required
                    >
                </div>

                <div class="field">
                    <label for="konfirmasi_password">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Ulangi kata sandi"
                        required
                    >
                </div>

                <button type="submit" class="btn-register">Buat Akun Karesbook</button>
            </form>

            <div class="helper-footer">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </section>
    </div>
</main>

</body>
</html>