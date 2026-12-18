<?php
session_start();
$user_nama = $_SESSION["user_nama"] ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Karesbook - Web Informasi Perpustakaan</title>

<style>
:root {
    --navy: #17245f;
    --blue: #2446a8;
    --bg: #ebebeb;
    --ink: #172033;
    --muted: #667085;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: var(--bg);
    color: var(--ink);
    line-height: 1.6;
}

/* NAVBAR */
header {
    background: rgba(255, 255, 255, 0.58);
    border-bottom: 1px solid rgba(255, 255, 255, 0.38);
    box-shadow: 0 6px 24px rgba(23, 36, 95, 0.08);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1000;
}

.nav {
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

.logo {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    flex-shrink: 0;

}

.logo img {
    width: 42px;
    height: 42px;
    object-fit: contain;
    display: block;
}

nav {
    display: flex;
    align-items: center;
    gap: 25px;
}

nav a {
    
    color: #17245f;
    text-decoration: none;
    font-size: 15px;
    font-weight: bold;
}

/* WARNA NAMA PENGGUNA */

nav .nav-user {
    color: #000000;
    font-weight: bold;
    font-size: 15px;
}

/* WARNA JUDUL BESAR DI BANNER */
.hero h1 {
    color: #ffffff !important;
}

nav a.nav-login {
    background: #eef4ff;
    color: var(--blue);
    padding: 8px 16px;
    border-radius: 10px;
    transition: background 0.2s ease;
}

nav a.nav-login:hover {
   background: #dfeaff;
}

/* HERO */
.hero-wrapper {
    background:
        linear-gradient(
            rgba(0, 0, 0, 0.50),
            rgba(0, 0, 0, 0.50)
        ),
        url('images/banner-karesbook.png');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    color: white;
}

.hero {
    background: transparent;
    min-height: 480px;
    /* Ruang tambahan agar teks hero tidak tertutup navbar fixed */
    padding: 150px 0 70px;
}

.hero-inner {
    max-width: 1120px;
    margin: auto;
    padding: 0 22px;
}

.eyebrow {
    font-size: 12px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #c9e5ff;
    font-weight: bold;
}

h1 {
    font-size: 54px;
    margin: 12px 0;
}

.hero p {
    max-width: 620px;
    color: #e2ebff;
}

/* SEARCH */
.search {
    display: flex;
    max-width: 620px;
    background: white;
    border-radius: 12px;
    padding: 6px;
}

.search input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    padding: 12px;
    font-size: 15px;
}

.search button {
    border: none;
    background: #f4b942;
    padding: 12px 22px;
    border-radius: 9px;
    font-weight: bold;
    cursor: pointer;
}

/* MAIN */
main {
    max-width: 1120px;
    margin: auto;
    padding: 42px 22px 70px;
}

h2 {
    font-size: 26px;
    color: var(--navy);
}

.sub {
    color: var(--muted);
    font-size: 14px;
}

/* STATISTIK */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.stat {
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 14px;
    padding: 18px;
    box-shadow: 0 8px 25px rgba(21, 36, 90, 0.08);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.stat strong {
    display: block;
    font-size: 25px;
    color: #17245f;
}

/* KATEGORI */
.categories {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 20px;
}

.category {
    appearance: none;
    width: 100%;
    min-height: 158px;
    padding: 20px 16px;
    border: 1px solid rgba(203, 213, 238, 0.8);
    border-radius: 17px;
    background: rgba(255, 255, 255, 0.72);
    box-shadow: 0 8px 24px rgba(23, 36, 95, 0.07);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 7px;
    color: var(--ink);
    cursor: pointer;
    transition: transform 0.22s ease, box-shadow 0.22s ease,
                background 0.22s ease, border-color 0.22s ease;
}

.category-icon {
    width: 54px;
    height: 54px;
    object-fit: contain;
    display: block;
    margin: 0 auto 3px;
    flex: 0 0 auto;
}

.category strong {
    display: block;
    color: var(--navy);
    font-size: 14px;
    line-height: 1.35;
    margin: 0;
}

.category small {
    display: block;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.4;
}

.category:hover {
    transform: translateY(-4px);
    background: rgba(255, 255, 255, 0.9);
    border-color: #9bb5ef;
    box-shadow: 0 13px 28px rgba(36, 70, 168, 0.13);
}

.category.active {
    background: rgba(232, 240, 255, 0.88);
    border-color: #7899e6;
    box-shadow: 0 0 0 3px rgba(36, 70, 168, 0.08),
                0 10px 24px rgba(36, 70, 168, 0.10);
}

/* KOLEKSI BUKU */

.books {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.book {
    background: rgba(255, 255, 255, 0.76);
    border: 1px solid rgba(255, 255, 255, 0.62);
    border-radius: 15px;
    padding: 18px;
    display: flex;
    gap: 15px;
    min-height: 185px;
    box-shadow: 0 8px 24px rgba(23, 36, 95, 0.06);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

/* CSS NOMOR 2 */
.cover-img {
    width: 92px;
    min-width: 92px;
    height: 135px;
    object-fit: cover;
    border-radius: 7px;
    display: block;
    flex-shrink: 0;
}

/* CSS NOMOR 3 */
.book > div {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.book h3 {
    margin-top: 8px;
    margin-bottom: 10px;
    font-size: 16px;
}

.book p {
    font-size: 13px;
    line-height: 1.6;

}

.cover {
    width: 92px;
    min-width: 92px;
    height: 135px;
    border-radius: 7px;
    background: linear-gradient(
        145deg,
        #2446a8,
        #17245f
    );
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 9px;
    font-weight: bold;
    font-size: 12px;
}

.cover.green {
    background: linear-gradient(145deg, #277c72, #14534e);
}

.cover.orange {
    background: linear-gradient(145deg, #d28a2e, #8e4a18);
}

.cover.purple {
    background: linear-gradient(145deg, #7955a6, #42276b);
}

.tag {
    display: inline-block;
    background: #eef3ff;
    color: #2446a8;
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
}

.book h3 {
    font-size: 16px;
    margin: 8px 0 5px;
    line-height: 1.35;
}

.book p {
    font-size: 12px;
    color: var(--muted);
}

.book-actions {
    margin-top: auto;
    padding-top: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.avail {
    font-size: 11px;
    color: #16804b;
    font-weight: bold;
    margin: 0;
    white-space: nowrap;
}

.book .borrow {
    display: inline-block;
    margin: 0;
    white-space: nowrap;
    border: 1px solid #cbd5ee;
    background: white;
    color: var(--blue);
    padding: 6px 10px;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.book .borrow:hover {
    background: #eef4ff;
    border-color: #8ba8ee;
}

/* INFORMASI */
.info-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 20px;
    margin-top: 48px;
}

.panel {
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(255, 255, 255, 0.58);
    border-radius: 15px;
    padding: 24px;
    box-shadow: 0 8px 24px rgba(23, 36, 95, 0.06);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
}

.hours {
    width: 100%;
    border-collapse: collapse;
}

.hours td {
    padding: 9px 0;
    border-bottom: 1px solid #e6eaf1;
}

.hours td:last-child {
    text-align: right;
    color: var(--muted);
}

/* FOOTER */
footer {
    background: #111b4d;
    color: #dbe5ff;
    padding: 28px 22px;
    text-align: center;
}

/* RESPONSIVE */
@media(max-width: 850px) {
    .books {
        grid-template-columns: repeat(2, 1fr);
    }

    .categories {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 620px) {
    .books,
    .stats,
    .info-grid {
        grid-template-columns: 1fr;
    }

    h1 {
        font-size: 36px;
    }

    .hero-inner {
        padding: 0 22px;
    }

    .categories {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
</head>

<body>

<!-- PEMBUNGKUS BACKGROUND -->
<div class="hero-wrapper">

<!-- NAVBAR -->
<header>
<div class="nav">

    <a class="brand" href="#beranda">
        <span class="logo">
            <img src="images/logo-karesbook.png" alt="Logo Karesbook">
        </span>
       
        <span>
            KARESBOOK<br>
            <small>PUSAT BUKU KOTA BOGOR</small>
        </span>
    </a>

    <nav>
        <?php if (($_SESSION["user_role"] ?? "") === "pustakawan"): ?>
    <a href="admin/dashboard.php">Dashboard</a>
<?php endif; ?>
        <a href="#beranda">Beranda</a>
        <a href="#kategori">Kategori</a>
        <a href="#koleksi">Koleksi Buku</a>
        <a href="#layanan">Layanan</a>
        <a href="#tentang">Tentang</a>
        <?php if ($user_nama): ?>
            <a href="peminjaman_buku.php">Pinjam Buku</a>
            <span class="nav-user">Halo, <?= htmlspecialchars($user_nama, ENT_QUOTES, "UTF-8") ?></span>
            <a href="logout.php" class="nav-logout">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="nav-login">Masuk</a>
        <?php endif; ?>
    </nav>

</div>
</header>

<!-- HALAMAN UTAMA -->
<section class="hero" id="beranda">
<div class="hero-inner">

    <div class="eyebrow">
        Temukan ilmu, buka peluang
    </div>

    <h1>Karesbook</h1>

    <p>
        Jelajahi koleksi buku, temukan referensi,
        dan dapatkan informasi layanan perpustakaan
        dengan mudah melalui satu halaman.
    </p>

    <form class="search" id="searchForm">
        <input
            id="searchInput"
            type="search"
            placeholder="Cari judul buku, penulis, atau kategori..."
        >

        <button type="submit">Cari Buku</button>
    </form>

</div>
</section>

</div><!-- akhir hero-wrapper -->

<main>

<!-- STATISTIK -->
<section class="stats">

    <div class="stat">
        <strong>6</strong>
        Koleksi buku dan referensi
    </div>

    <div class="stat">
        <strong>4</strong>
        Kategori bacaan
    </div>

    <div class="stat">
        <strong>Senin-Sabtu</strong>
        Hari layanan perpustakaan
    </div>

</section>

<!-- KATEGORI -->
<section id="kategori" style="padding-top:45px">

    <h2>Kategori Buku</h2>
    <p class="sub">
        Pilih kategori untuk menyaring koleksi.
    </p>

<div class="categories">

    <button class="category" data-category="Teknologi">
        <img src="images/kategori/teknologi.png"
             class="category-icon" alt="Teknologi">
        <strong>Teknologi</strong>
        <small>Komputer dan digital</small>
    </button>

    <button class="category" data-category="Pendidikan">
        <img src="images/kategori/pendidikan.png"
             class="category-icon" alt="Pendidikan">
        <strong>Pendidikan</strong>
        <small>Belajar dan pengajaran</small>
    </button>

    <button class="category" data-category="Sastra">
        <img src="images/kategori/sastra.png"
             class="category-icon" alt="Sastra">
        <strong>Sastra</strong>
        <small>Novel dan karya sastra</small>
    </button>

    <button class="category" data-category="Bisnis">
        <img src="images/kategori/bisnis.png"
             class="category-icon" alt="Bisnis">
        <strong>Bisnis</strong>
        <small>Manajemen dan ekonomi</small>
    </button>

</div>
</section>

<!-- KOLEKSI BUKU -->
<section id="koleksi">

    <h2>Koleksi Buku</h2>
    <p class="sub" id="resultText">
        Beberapa koleksi pilihan yang tersedia di perpustakaan.
    </p>

    <div class="books">

        <article class="book"
        data-category="Teknologi"
        data-search="dasar pemrograman web andi">

            <img
                class="cover-img"
                src="images/buku/dasar-pemrograman-web.png"
                alt="Sampul Dasar Pemrograman Web"

>

            <div>
                <span class="tag">Teknologi</span>
                <h3>Dasar Pemrograman Web</h3>
                <p>
                    Penulis: Andi Pratama<br>
                    Terbit: 2023
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Dasar Pemrograman Web') ?>&penulis=<?= urlencode('Andi Pratama') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

        <article class="book"
        data-category="Teknologi"
        data-search="algoritma struktur data budi">

            <img
                class="cover-img"
                src="images/buku/algoritma.png"
                alt="Sampul Algoritma dan Struktur Data"

>

            <div>
                <span class="tag">Teknologi</span>
                <h3>Algoritma dan Struktur Data</h3>
                <p>
                    Penulis: Budi Santoso<br>
                    Terbit: 2022
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Algoritma dan Struktur Data') ?>&penulis=<?= urlencode('Budi Santoso') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

        <article class="book"
        data-category="Pendidikan"
        data-search="metode penelitian pendidikan siti">

            <img
                class="cover-img"
                src="images/buku/metode-penelitian.png"
                alt="Sampul Metode Penelitian Pendidikan"

>

            <div>
                <span class="tag">Pendidikan</span>
                <h3>Metode Penelitian Pendidikan</h3>
                <p>
                    Penulis: Siti Rahmawati<br>
                    Terbit: 2021
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Metode Penelitian Pendidikan') ?>&penulis=<?= urlencode('Siti Rahmawati') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

        <article class="book"
        data-category="Sastra"
        data-search="senja di ujung cerita novel">

            <img
                class="cover-img"
                src="images/buku/senja-di-ujung-cerita.png"
                alt="Sampul Senja di Ujung Cerita"

>
           
            <div>
                <span class="tag">Sastra</span>
                <h3>Senja di Ujung Cerita</h3>
                <p>
                    Penulis: N. Aulia<br>
                    Terbit: 2024
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Senja di Ujung Cerita') ?>&penulis=<?= urlencode('N. Aulia') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

        <article class="book"
        data-category="Bisnis"
        data-search="pengantar manajemen ekonomi">

            <img 
                class="cover-img"
                src="images/buku/pengantar-manajemen.png"
                alt="Sampul Pengantar Manajemen"

>

            <div>
                <span class="tag">Bisnis</span>
                <h3>Pengantar Manajemen</h3>
                <p>
                    Penulis: R. Kurniawan<br>
                    Terbit: 2020
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Pengantar Manajemen') ?>&penulis=<?= urlencode('R. Kurniawan') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

        <article class="book"
        data-category="Teknologi"
        data-search="basis data sistem informasi">

            <img
                class="cover-img"
                src="images/buku/sistem-basis-data.png"
                alt="Sampul Sistem Basis Data"

>

            <div>
                <span class="tag">Teknologi</span>
                <h3>Konsep Basis Data</h3>
                <p>
                    Penulis: D. Firmansyah<br>
                    Terbit: 2023
                </p>
                <div class="book-actions">

                    <span class="avail">● Tersedia</span>

                    <a class="borrow" href="peminjaman_buku.php?judul=<?= urlencode('Konsep Basis Data') ?>&penulis=<?= urlencode('D. Firmansyah') ?>">Ajukan peminjaman</a>

                </div>
            </div>
        </article>

    </div>
</section>

<!-- LAYANAN DAN TENTANG -->
<section class="info-grid" id="layanan">

    <div class="panel">

        <h2>Jam Operasional</h2>

        <p class="sub">
            Informasi waktu layanan perpustakaan.
        </p>

        <table class="hours">

            <tr>
                <td>Senin - Jumat</td>
                <td>08.00 - 16.00 WIB</td>
            </tr>

            <tr>
                <td>Sabtu</td>
                <td>08.00 - 12.00 WIB</td>
            </tr>

            <tr>
                <td>Minggu dan Hari Libur</td>
                <td>Tutup</td>
            </tr>

        </table>
    </div>

    <div class="panel" id="tentang">

        <h2>Tentang Perpustakaan</h2>

        <p class="sub">
            Perpustakaan menjadi pusat sumber informasi
            dan pembelajaran yang menyediakan bahan
            bacaan untuk mendukung kegiatan akademik
            serta meningkatkan budaya literasi.
        </p>

        <p>📍 Alamat: Bogor Kota.</p>

        <p>✉️ Email: karesbook@gmail.com</p>

    </div>

</section>

</main>

<!-- FOOTER -->
<footer>
    <strong>Karesbook</strong><br>
    Media informasi koleksi dan layanan perpustakaan
    <span id="year"></span>
</footer>

<script>

// MENGAMBIL ELEMEN HTML
const input = document.getElementById('searchInput');

const cards = [
    ...document.querySelectorAll('.book')
];

const resultText = document.getElementById('resultText');

let activeCategory = '';

// FUNGSI PENCARIAN DAN FILTER
function filterBooks() {

    const q = input.value.trim().toLowerCase();

    let count = 0;

    cards.forEach(card => {

        const matchText =
            (card.dataset.search + ' ' + card.innerText)
            .toLowerCase().includes(q);

        const matchCat =
            !activeCategory ||
            card.dataset.category === activeCategory;

        const show = matchText && matchCat;

        card.style.display = show ? 'flex' : 'none';

        if (show) count++;

    });

    resultText.textContent =
        count + ' koleksi ditemukan';

}

// MENJALANKAN PENCARIAN
document.getElementById('searchForm')
.addEventListener('submit', function(e) {

    e.preventDefault();

    filterBooks();

    document.getElementById('koleksi')
    .scrollIntoView({behavior: 'smooth'});

});

input.addEventListener('input', filterBooks);

// FILTER KATEGORI
document.querySelectorAll('.category')
.forEach(btn => {

    btn.addEventListener('click', () => {

        activeCategory =
            activeCategory === btn.dataset.category
            ? ''
            : btn.dataset.category;

        document.querySelectorAll('.category')
        .forEach(b => {

            b.classList.toggle(
                'active',
                b.dataset.category === activeCategory
            );

        });

        filterBooks();

    });

});

// MENAMPILKAN TAHUN
document.getElementById('year').textContent =
new Date().getFullYear();

</script>

</body>
</html>