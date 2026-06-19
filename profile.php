<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile | Sahrul Fahmi</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
}

body{
    background:#f5f5f7;
    color:#1d1d1f;
    transition:.3s;
}

body.dark{
    background:#111;
    color:white;
}

/* NAVBAR */
nav{
    position:sticky;
    top:0;
    z-index:999;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 7%;
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(20px);
    border-bottom:1px solid #e5e5e5;
}

body.dark nav{
    background:rgba(20,20,20,.85);
    border-bottom:1px solid #2a2a2a;
}

.logo{
    font-size:22px;
    font-weight:700;
}

body.dark .logo{
    color:white;
}

.menu{
    display:flex;
    align-items:center;
    gap:22px;
}

.menu a{
    text-decoration:none;
    color:#333;
    font-size:14px;
    transition:.3s;
}

body.dark .menu a{
    color:white;
}

.menu a:hover{
    color:#0071e3;
}

.toggle{
    border:none;
    background:#0071e3;
    color:white;
    padding:9px 15px;
    border-radius:999px;
    cursor:pointer;
    font-size:13px;
}

/* LAYOUT */
.container{
    width:88%;
    max-width:1200px;
    margin:28px auto;
    display:grid;
    grid-template-columns:320px 1fr;
    gap:24px;
}

/* LEFT PROFILE */
.left{
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(20px);
    border:1px solid #ececec;
    border-radius:24px;
    padding:28px;
    box-shadow:0 8px 24px rgba(0,0,0,.05);
    height:fit-content;
    position:sticky;
    top:90px;
}

body.dark .left{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.left img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:auto;
    margin-bottom:18px;
    border:4px solid white;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.left h1{
    text-align:center;
    font-size:28px;
    margin-bottom:8px;
}

.left h4{
    text-align:center;
    font-weight:500;
    color:#6e6e73;
}

body.dark .left h4{
    color:#c0c0c0;
}

.social{
    display:flex;
    justify-content:center;
    gap:10px;
    margin:24px 0;
}

.social a{
    width:42px;
    height:42px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    color:#333;
    background:#f0f0f2;
    transition:.3s;
}

body.dark .social a{
    background:#1c1c1c;
    color:white;
}

.social a:hover{
    transform:translateY(-3px);
    background:#0071e3;
    color:white;
}

.info p{
    margin:12px 0;
    color:#555;
    font-size:14px;
}

body.dark .info p{
    color:#c0c0c0;
}

/* RIGHT */
.right{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.card{
    background:white;
    border-radius:24px;
    padding:28px;
    box-shadow:0 8px 24px rgba(0,0,0,.05);
    border:1px solid #ececec;
    transition:.3s;
}

body.dark .card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.card:hover{
    transform:translateY(-3px);
}

.card h2{
    font-size:24px;
    margin-bottom:18px;
}

.card p,
.card li{
    color:#555;
    line-height:1.8;
}

body.dark .card p,
body.dark .card li{
    color:#c0c0c0;
}

.card ul{
    padding-left:22px;
}

/* SKILLS */
.skills{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.skill{
    padding:10px 16px;
    border-radius:999px;
    background:#f3f4f6;
    font-size:13px;
    font-weight:600;
    transition:.3s;
}

body.dark .skill{
    background:#1c1c1c;
    color:white;
}

.skill:hover{
    background:#0071e3;
    color:white;
}

/* MOBILE */
@media(max-width:950px){
    .container{
        grid-template-columns:1fr;
    }

    .left{
        position:static;
    }

    .menu a{
        display:none;
    }
}
</style>
</head>
<body>

<nav>
    <div class="logo">SahrulFahmi</div>

    <div class="menu">
        <a href="index.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="barang.php">Produk</a>
        <button class="toggle" onclick="toggleDark()">Mode</button>
    </div>
</nav>

<div class="container">

    <div class="left">
        <img src="SahrulFahmi.png" alt="Profile">

        <h1>Sahrul Fahmi</h1>
        <h4>Mahasiswa • Developer • CEO MBG</h4>

        <div class="social">
            <a href="https://www.instagram.com/_rulieth?igsh=bmFubWdoMGlieThj"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://github.com/sahrulfahmi471-ai"><i class="fa-brands fa-github"></i></a>
            <a href="https://www.facebook.com/sahrul.fahmi.50746"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
            <a href="https://www.linkedin.com/in/sahrul-fahmi-a427993b5"><i class="fa-brands fa-linkedin"></i></a>
        </div>

        <div class="info">
            <p>📧 sahrulfahmi471@gmail.com</p>
            <p>📍 Serang, Banten</p>
            <p>📱 085718303846</p>
            <p>🎓 Mahasiswa</p>
        </div>
    </div>

    <div class="right">

        <div class="card">
            <h2>Tentang Saya</h2>
            <p>
                Mahasiswa aktif Program Studi Manajemen Informatika yang memiliki
                motivasi tinggi untuk belajar dan mengembangkan kemampuan kerja.
                Memiliki ketertarikan pada pengembangan website, desain UI modern,
                dan teknologi berbasis web.
            </p>
        </div>

        <div class="card">
            <h2>Pendidikan</h2>
            <ul>
                <li>Politeknik PGRI Banten — Manajemen Informatika</li>
                <li>SMAN 1 Padarincang — IPS</li>
            </ul>
        </div>

        <div class="card">
            <h2>Skills</h2>
            <div class="skills">
                <div class="skill">HTML</div>
                <div class="skill">CSS</div>
                <div class="skill">PHP</div>
                <div class="skill">MySQL</div>
                <div class="skill">Ternak Lele</div>
                <div class="skill">Problem Solving</div>
                <div class="skill">Video Editing</div>
                <div class="skill">Adaptability</div>
            </div>
        </div>

        <div class="card">
            <h2>Pengalaman</h2>
            <ul>
                <li>Editing video konten berita menggunakan CapCut saat magang.</li>
                <li>Mengoptimalkan program organisasi melalui komunikasi efektif.</li>
                <li>Membangun relasi eksternal dengan organisasi dan mitra kampus.</li>
            </ul>
        </div>

    </div>
</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>