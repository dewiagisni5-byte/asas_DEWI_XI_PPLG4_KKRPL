<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil PPLG SMKN 4 Tasikmalaya</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f7fc;
    color: #222;
}

/* HEADER */
header {
    background: white;
    padding: 15px 7%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px #ddd;
    position: sticky;
    top: 0;
    z-index: 10;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    width: 45px;
    height: 45px;
    object-fit: contain;
}

.logo h3 {
    font-size: 14px;
    color: #123d72;
}

.logo p {
    font-size: 11px;
}

header nav {
    display: flex;
    gap: 25px;
}

header nav a {
    text-decoration: none;
    color: #222;
    font-size: 14px;
    cursor: pointer;
}

header nav a:hover {
    color: #1675ed;
}

/* HALAMAN */
.page {
    display: none;
    padding: 30px 8%;
    min-height: 75vh;
}

.page.active {
    display: block;
}

h2 {
    margin-bottom: 20px;
    color: #174b83;
}

/* HOME */
.hero {
    background: linear-gradient(120deg, #c7eff7, #dceaff);
    border: 1px solid #3984ff;
    border-radius: 18px;
    padding: 35px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
}

.hero h1 {
    font-size: 30px;
    color: #123d72;
}

.hero p {
    margin-top: 10px;
    font-size: 15px;
}

.hero-icon {
    font-size: 80px;
}

.facilities {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin: 20px 0;
}

.facility {
    background: white;
    padding: 20px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 2px 8px #ddd;
}

.facility span {
    font-size: 30px;
}

.facility p {
    font-size: 13px;
    margin-top: 8px;
}

.info {
    background: #c9eff7;
    border: 1px solid #3984ff;
    border-radius: 15px;
    padding: 20px;
    margin-top: 25px;
}

.info p {
    font-size: 14px;
    line-height: 1.7;
}

.activity {
    margin-top: 25px;
}

.activity-box {
    background: #d9edff;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    font-size: 45px;
}

/* DATA GURU */
.teacher-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.teacher {
    display: flex;
    align-items: center;
    gap: 15px;
    background: white;
    padding: 18px;
    border-radius: 15px;
    box-shadow: 0 2px 8px #ddd;
    cursor: pointer;
    border: 1px solid #eee;
}

.teacher:hover {
    border-color: #3984ff;
    transform: translateY(-3px);
}

.avatar {
    width: 65px;
    height: 65px;
    background: #d8eaff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    flex-shrink: 0;
}

.teacher h3 {
    font-size: 16px;
}

.teacher p {
    font-size: 12px;
    color: #777;
    margin-top: 5px;
}

.arrow {
    margin-left: auto;
    font-size: 22px;
}

/* PROFIL */
.profile-card {
    background: linear-gradient(120deg, #d5f4fa, #dceaff);
    border: 1px solid #3984ff;
    border-radius: 25px;
    padding: 30px;
    max-width: 550px;
    margin: auto;
    display: flex;
    align-items: center;
    gap: 25px;
}

.profile-avatar {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 65px;
}

.profile-card h3 {
    margin-bottom: 10px;
}

.profile-card p {
    font-size: 14px;
    line-height: 1.8;
}

.about-box {
    background: white;
    border: 1px solid #3984ff;
    border-radius: 18px;
    padding: 20px;
    margin-top: 20px;
}

.about-box p {
    font-size: 14px;
    line-height: 1.7;
}

/* DETAIL GURU */
.back {
    border: none;
    background: none;
    font-size: 25px;
    cursor: pointer;
    margin-bottom: 20px;
}

.detail {
    max-width: 550px;
    margin: auto;
    text-align: center;
}

.detail-avatar {
    width: 120px;
    height: 120px;
    margin: 15px auto;
    background: #d8eaff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 65px;
}

.detail h3 {
    margin: 10px;
}

.detail p {
    font-size: 13px;
    color: #777;
}

.detail-info {
    background: white;
    border: 1px solid #3984ff;
    border-radius: 15px;
    padding: 20px;
    margin-top: 30px;
}

.detail-info p {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    color: #222;
    font-size: 14px;
}

.detail-info p:last-child {
    border-bottom: none;
}

/* FOOTER NAVIGASI */
.bottom-nav {
    display: none;
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #c9eff7;
    padding: 10px;
    justify-content: space-around;
    z-index: 20;
}

.bottom-nav button {
    border: none;
    background: none;
    color: #1675bd;
    cursor: pointer;
    font-size: 13px;
}

.bottom-nav span {
    display: block;
    font-size: 22px;
    margin-bottom: 3px;
}

/* RESPONSIVE */
@media(max-width: 700px) {

    header {
        padding: 10px 15px;
    }

    header nav {
        display: none;
    }

    .logo img {
        width: 35px;
        height: 35px;
    }

    .page {
        padding: 20px 15px 90px;
    }

    .hero {
        padding: 20px;
    }

    .hero h1 {
        font-size: 23px;
    }

    .hero-icon {
        font-size: 55px;
    }

    .facilities {
        gap: 8px;
    }

    .facility {
        padding: 12px 5px;
    }

    .facility p {
        font-size: 10px;
    }

    .teacher-list {
        grid-template-columns: 1fr;
    }

    .teacher {
        padding: 12px;
    }

    .profile-card {
        padding: 18px;
        gap: 12px;
    }

    .profile-avatar {
        width: 85px;
        height: 85px;
        font-size: 50px;
    }

    .profile-card h3 {
        font-size: 17px;
    }

    .bottom-nav {
        display: flex;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <img src="<?php echo e(asset('images/logo.JPG')); ?>" alt="Logo SMKN 4">
        <div>
            <h3>SMK NEGERI 4</h3>
            <p>TASIKMALAYA</p>
        </div>
    </div>

    <nav>
        <a onclick="showPage('home')">Home</a>
        <a onclick="showPage('guru')">Data Guru</a>
        <a onclick="showPage('profil')">Profil</a>
    </nav>
</header>

<!-- HOME -->
<section id="home" class="page active">

    <div class="hero">
        <div>
            <h1>JURUSAN<br>PPLG</h1>
            <p>Pengembangan Perangkat Lunak dan Gim</p>
        </div>
        <div class="hero-icon">💻</div>
    </div>

    <h2>Fasilitas Kami</h2>

    <div class="facilities">
        <div class="facility">
            <span>🖥️</span>
            <p>Laboratorium Komputer</p>
        </div>

        <div class="facility">
            <span>📶</span>
            <p>Akses Internet</p>
        </div>

        <div class="facility">
            <span>👨‍💻</span>
            <p>Guru Kompeten</p>
        </div>
    </div>

    <div class="info">
        <h3>Tentang PPLG</h3>
        <p>
            PPLG (Pengembangan Perangkat Lunak dan Gim)
            adalah jurusan yang mempelajari pembuatan
            website, aplikasi, pemrograman, serta
            pengembangan teknologi digital.
        </p>
    </div>

    <div class="activity">
        <h3>Kegiatan Kami</h3>
        <div class="activity-box">👨‍💻 💻 👩‍💻</div>
    </div>

</section>

<!-- DATA GURU -->
<section id="guru" class="page">

    <h2>Data Guru</h2>

    <div class="teacher-list">

        <div class="teacher" onclick="detailGuru(0)">
            <div class="avatar">👩🏻‍🏫</div>
            <div>
                <h3>Ibu Suminar</h3>
                <p>Program Web</p>
            </div>
            <span class="arrow">›</span>
        </div>

        <div class="teacher" onclick="detailGuru(1)">
            <div class="avatar">👨🏻‍🏫</div>
            <div>
                <h3>Pak Bintang</h3>
                <p>Desain Web</p>
            </div>
            <span class="arrow">›</span>
        </div>

        <div class="teacher" onclick="detailGuru(2)">
            <div class="avatar">👨🏻‍🏫</div>
            <div>
                <h3>Pak Andi</h3>
                <p>Database</p>
            </div>
            <span class="arrow">›</span>
        </div>

        <div class="teacher" onclick="detailGuru(3)">
            <div class="avatar">👩🏻‍🏫</div>
            <div>
                <h3>Ibu Joy</h3>
                <p>Program Mobile</p>
            </div>
            <span class="arrow">›</span>
        </div>

    </div>

</section>

<!-- PROFIL -->
<section id="profil" class="page">

    <div class="profile-card">
        <div class="profile-avatar">👩🏻‍💻</div>

        <div>
            <h3>Dewi Agisni</h3>
            <p>XI PPLG 4</p>
            <p>SMK NEGERI 4 TASIKMALAYA</p>
        </div>
    </div>

    <div class="about-box">
        <h3>Tentang PPLG</h3>
        <p>
            PPLG (Pengembangan Perangkat Lunak dan Gim)
            adalah jurusan yang mempelajari berbagai
            teknologi digital, pemrograman, pembuatan
            website, aplikasi, dan pengembangan gim.
        </p>
    </div>

    <div class="about-box">
        <h3>VISI</h3>
        <p>
            Visi SMKN 4 Tasikmalaya adalah terwujudnya
            lulusan yang cerdas, aktif, kompeten,
            adaptif, dan produktif berlandaskan iman
            dan takwa.
        </p>
    </div>

</section>

<!-- DETAIL GURU -->
<section id="detail" class="page">

    <button class="back" onclick="showPage('guru')">‹</button>

    <div class="detail">

        <div class="detail-avatar" id="foto">👩🏻‍🏫</div>

        <h3 id="nama">Ibu Suminar</h3>
        <p>Guru Jurusan PPLG</p>

        <div class="detail-info">

            <p><b>Nama Guru :</b> <span id="namaInfo"></span></p>

            <p><b>NIP :</b> <span id="nip"></span></p>

            <p><b>Mata Pelajaran :</b> <span id="mapel"></span></p>

            <p><b>Jabatan :</b> Guru</p>

        </div>

    </div>

</section>

<!-- NAVIGASI BAWAH -->
<div class="bottom-nav">

    <button onclick="showPage('home')">
        <span>⌂</span>
        Home
    </button>

    <button onclick="showPage('guru')">
        <span>👥</span>
        Data Guru
    </button>

    <button onclick="showPage('profil')">
        <span>👤</span>
        Profil
    </button>

</div>

<script>

// PINDAH HALAMAN
function showPage(id) {

    document.querySelectorAll('.page').forEach(page => {
        page.classList.remove('active');
    });

    document.getElementById(id).classList.add('active');

    window.scrollTo(0, 0);
}

// DATA GURU
const guru = [
    {
        nama: "Ibu Suminar",
        nip: "846920376",
        mapel: "Program Web",
        foto: "👩🏻‍🏫"
    },
    {
        nama: "Pak Bintang",
        nip: "846920376",
        mapel: "Desain Web",
        foto: "👨🏻‍🏫"
    },
    {
        nama: "Pak Andi",
        nip: "846920376",
        mapel: "Data Base",
        foto: "👨🏻‍🏫"
    },
    {
        nama: "Ibu Joy",
        nip: "846920376",
        mapel: "Program Mobile",
        foto: "👩🏻‍🏫"
    }
];

// DETAIL GURU
function detailGuru(index) {

    let data = guru[index];

    document.getElementById('nama').innerText = data.nama;
    document.getElementById('namaInfo').innerText = data.nama;
    document.getElementById('nip').innerText = data.nip;
    document.getElementById('mapel').innerText = data.mapel;
    document.getElementById('foto').innerText = data.foto;

    showPage('detail');
}

</script>

</body>
</html><?php /**PATH C:\laragon\www\dewiasas\resources\views/portofolio/website.blade.php ENDPATH**/ ?>