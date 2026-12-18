<?php
session_start();
require_once "koneksi.php";

$error = "";
$sukses = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email       = trim($_POST["email"] ?? "");
    $sandi_baru  = $_POST["sandi_baru"] ?? "";
    $konfirmasi  = $_POST["konfirmasi_sandi"] ?? "";

    if ($email === "" || $sandi_baru === "" || $konfirmasi === "") {
        $error = "Silakan lengkapi email dan kata sandi baru terlebih dahulu.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email belum sesuai, cek kembali ya.";
    } elseif (strlen($sandi_baru) < 6) {
        $error = "Kata sandi baru minimal 6 karakter.";
    } elseif ($sandi_baru !== $konfirmasi) {
        $error = "Konfirmasi kata sandi tidak cocok.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);
        $user  = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($cek);

        if (!$user) {
            $error = "Email tersebut belum terdaftar di Karesbook.";
        } else {
            $hash_baru = password_hash($sandi_baru, PASSWORD_DEFAULT);
            $update = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($update, "si", $hash_baru, $user["id"]);

            if (mysqli_stmt_execute($update)) {
                $sukses = "Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru.";
                $email = "";
            } else {
                $error = "Terjadi kendala saat memperbarui kata sandi.";
            }

            mysqli_stmt_close($update);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Kata Sandi - Karesbook</title>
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

.wrap {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 36px 20px;
}

.card {
    width: 100%;
    max-width: 880px;
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    box-shadow: 0 14px 36px rgba(21, 36, 90, 0.08);
}

.side {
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

.side h2 {
    margin: 0 0 10px;
    font-size: 26px;
    line-height: 1.25;
}

.side p {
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

.form-box {
    padding: 36px 34px;
}

.form-box h1 {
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
}

.field input:focus {
    background: #ffffff;
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(36, 70, 168, 0.14);
}

.btn-submit {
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
}

.btn-submit:hover {
    filter: brightness(1.05);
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
    .card {
        grid-template-columns: 1fr;
    }

    .side {
        padding: 26px 24px;
    }

    .form-box {
        padding: 28px 22px;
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
        <a class="back-link" href="login.php">← Kembali ke Masuk</a>
    </div>
</header>

<main class="wrap">
    <div class="card">
        <section class="side">
            <div>
                <span class="pill">Pemulihan Akun</span>
                <h2>Atur ulang kata sandi akunmu</h2>
                <p>
                    Masukkan email yang terdaftar lalu tentukan kata sandi baru agar
                    kamu bisa kembali mengakses layanan Karesbook.
                </p>
            </div>
            <div class="side-note">
                Layanan Karesbook • Senin–Sabtu
            </div>
        </section>

        <section class="form-box">
            <h1>Lupa Kata Sandi</h1>
            <p class="subtitle">Ganti kata sandi dengan kombinasi baru yang mudah diingat.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>

            <?php if ($sukses !== ""): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($sukses, ENT_QUOTES, "UTF-8") ?>
                    <a href="login.php">Ke halaman masuk</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="lupa_password.php" novalidate>
                <div class="field">
                    <label for="email">Email Terdaftar</label>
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
                    <label for="sandi_baru">Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="sandi_baru"
                        name="sandi_baru"
                        placeholder="Minimal 6 karakter"
                        required
                    >
                </div>

                <div class="field">
                    <label for="konfirmasi_sandi">Konfirmasi Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="konfirmasi_sandi"
                        name="konfirmasi_sandi"
                        placeholder="Ulangi kata sandi baru"
                        required
                    >
                </div>

                <button type="submit" class="btn-submit">Simpan Kata Sandi Baru</button>
            </form>

            <div class="helper-footer">
                Sudah ingat kata sandi? <a href="login.php">Masuk di sini</a>
            </div>
        </section>
    </div>
</main>

</body>
</html>