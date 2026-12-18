<?php
session_start();
require_once "koneksi.php";

// Jika sudah login, langsung arahkan ke halaman utama
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";
$email_input = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_input = trim($_POST["email"] ?? "");
    $password    = $_POST["password"] ?? "";

    if ($email_input === "" || $password === "") {
        $error = "Silakan isi email dan kata sandi terlebih dahulu.";
    } elseif (!filter_var($email_input, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email belum sesuai, cek kembali ya.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, email, password, role FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email_input);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_nama"] = $user["nama_lengkap"];
            $_SESSION["user_role"] = $user["role"];

            // Akun pustakawan diarahkan ke dashboard administrator.
            if ($user["role"] === "pustakawan") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Email atau kata sandi belum tepat. Coba periksa kembali.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk - Karesbook</title>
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

/* TOPBAR SEDERHANA */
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

.login-logo {
    width: 100px;
    height: 100px;
    object-fit: contain;
    display: block;
    margin: 0 auto 15px;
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
    transition: background 0.2s ease;
}

.back-link:hover {
    background: #dfeaff;
}

/* AREA LOGIN */
.login-wrap {
    flex: 1;
    display: grid;
    place-items: center;
    padding: 36px 20px;
}

.login-card {
    width: 100%;
    max-width: 900px;
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 0.92fr 1.08fr;
    box-shadow: 0 14px 36px rgba(21, 36, 90, 0.08);
}

.login-side {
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

.login-side h2 {
    margin: 0 0 10px;
    font-size: 26px;
    line-height: 1.25;
}

.login-side p {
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

.login-form-box {
    padding: 38px 34px;
}

.login-form-box h1 {
    margin: 0 0 6px;
    font-size: 25px;
    color: var(--navy);
}

.subtitle {
    margin: 0 0 22px;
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
    margin-bottom: 18px;
}

.field {
    margin-bottom: 16px;
}

.field label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    color: var(--navy);
    margin-bottom: 6px;
}

.input-wrap {
    position: relative;
}

.field input {
    width: 100%;
    padding: 12px 14px;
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

.toggle-pass {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: var(--blue);
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    padding: 4px;
}

.form-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
    color: var(--muted);
    margin: 10px 0 22px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
}

.btn-login {
    width: 100%;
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

.btn-login:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
}

.helper-footer {
    margin-top: 18px;
    font-size: 12.5px;
    color: var(--muted);
    text-align: center;
}

.helper-footer a {
    color: var(--blue);
    font-weight: bold;
    text-decoration: none;
}

@media (max-width: 760px) {
    .login-card {
        grid-template-columns: 1fr;
    }

    .login-side {
        padding: 26px 24px;
    }

    .login-form-box {
        padding: 28px 22px;
    }
}
</style>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">
            <img src="images/logo-karesbook.png" alt="Logo Karesbook"
            class="login-logo">
            <span>
                KARESBOOK<br>
                <small>PUSAT BUKU KOTA BOGOR</small>
            </span>
        </a>
        <a class="back-link" href="index.php">← Kembali ke Beranda</a>
    </div>
</header>

<main class="login-wrap">
    <div class="login-card">
        <section class="login-side">
            <div>
                <span class="pill">Akun Perpustakaan</span>
                <h2>Selamat datang kembali di Karesbook</h2>
                <p>
                    Masuk untuk mengecek koleksi bacaan, merapikan daftar referensi,
                    dan mengakses layanan perpustakaan dengan lebih nyaman.
                </p>
            </div>
            <div class="side-note">
                Layanan Karesbook • Senin–Sabtu
            </div>
        </section>

        <section class="login-form-box">
            <h1>Masuk Akun</h1>
            <p class="subtitle">Gunakan email terdaftar untuk melanjutkan.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            value="<?= htmlspecialchars($email_input, ENT_QUOTES, "UTF-8") ?>"
                            required
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                        >
                        <button type="button" class="toggle-pass" id="togglePass">Lihat</button>
                    </div>
                </div>

                <div class="form-actions">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span>Ingat sesi ini</span>
                    </label>
                    <a href="lupa_password.php" style="color: var (--blue); font weight: bold; text-decoration none;">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn-login">Masuk ke Karesbook</button>
            </form>

            <div class="helper-footer">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
        </section>
    </div>
</main>

<script>
const passInput = document.getElementById("password");
const toggleBtn = document.getElementById("togglePass");

toggleBtn.addEventListener("click", () => {
    const isHidden = passInput.type === "password";
    passInput.type = isHidden ? "text" : "password";
    toggleBtn.textContent = isHidden ? "Sembunyi" : "Lihat";
});
</script>

</body>
</html>