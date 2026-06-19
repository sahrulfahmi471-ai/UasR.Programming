<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Project UAS</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f5f5f7;
    color:#1d1d1f;
    transition:.3s;
}

/* DARK MODE */
body.dark{
    background:#111;
    color:#fff;
}

body.dark nav{
    background:rgba(20,20,20,.75);
    border-bottom:1px solid #2a2a2a;
}

body.dark .menu a,
body.dark .logo{
    color:white;
}

body.dark .panel{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.1);
}

body.dark .feature{
    background:rgba(255,255,255,.04);
}

body.dark p{
    color:#b0b0b0 !important;
}

nav{
    position:fixed;
    top:0;
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 8%;
    background:rgba(255,255,255,.8);
    backdrop-filter:blur(20px);
    border-bottom:1px solid #e5e5e5;
    z-index:999;
}

.logo{
    font-size:24px;
    font-weight:700;
}

.menu a{
    text-decoration:none;
    color:#333;
    margin-left:24px;
    font-size:15px;
    transition:.3s;
}

.menu a:hover{
    color:#0071e3;
}

.toggle{
    border:none;
    background:#0071e3;
    color:white;
    padding:10px 16px;
    border-radius:999px;
    cursor:pointer;
}

/* HERO */
.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:100px 8%;
    gap:60px;
}

.left{
    width:50%;
}

.badge{
    display:inline-block;
    padding:10px 16px;
    border-radius:999px;
    background:#ededf0;
    margin-bottom:25px;
    font-size:14px;
}

.left h1{
    font-size:58px;
    line-height:1.1;
    letter-spacing:-1px;
    margin-bottom:24px;
}

.left p{
    font-size:20px;
    color:#6e6e73;
    line-height:1.8;
    margin-bottom:35px;
}

.buttons{
    display:flex;
    gap:14px;
}

.btn{
    padding:15px 28px;
    border-radius:999px;
    text-decoration:none;
    font-weight:500;
    transition:.3s;
}

.primary{
    background:#0071e3;
    color:white;
}

.primary:hover{
    transform:translateY(-3px);
}

.secondary{
    border:1px solid #d0d0d5;
    color:#111;
    background:white;
}

.secondary:hover{
    transform:translateY(-3px);
}

.right{
    width:40%;
}

/* Glass Panel */
.panel{
    padding:28px;
    border-radius:28px;
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(24px);
    border:1px solid rgba(255,255,255,.7);
    box-shadow:0 15px 40px rgba(0,0,0,.06);
    transition:.4s;
}

.panel:hover{
    transform:translateY(-5px);
}

.panel h3{
    font-size:28px;
    margin-bottom:20px;
}

.feature{
    padding:18px;
    border-radius:18px;
    background:#fafafa;
    margin-bottom:16px;
    transition:.3s;
}

.feature:hover{
    transform:translateX(5px);
}

.feature h4{
    margin-bottom:8px;
}

.feature p{
    font-size:14px;
    color:#6e6e73;
}

/* Reveal */
.reveal{
    opacity:0;
    transform:translateY(60px);
    transition:all 1s ease;
}

.reveal.active{
    opacity:1;
    transform:translateY(0);
}

/* Mobile */
@media(max-width:900px){
    .hero{
        flex-direction:column;
        text-align:center;
        padding-top:150px;
    }

    .left,.right{
        width:100%;
    }

    .left h1{
        font-size:40px;
    }

    .left p{
        font-size:17px;
    }

    .buttons{
        justify-content:center;
        flex-wrap:wrap;
    }

    .menu{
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
    </div>

    <button class="toggle" onclick="toggleDark()">Mode</button>
</nav>

<section class="hero">
    <div class="left reveal">
        <div class="badge">Project UAS Programming</div>

        <h1>Project UAS Programming</h1>

        <p>
            Website ini dibuat untuk menampilkan portfolio pribadi serta mengelola data produk secara efisien melalui fitur Create, Read, Update, dan Delete.
        </p>

        <div class="buttons">
            <a href="profile.php" class="btn primary">Lihat Profile</a>
            <a href="barang.php" class="btn secondary">Lihat Produk</a>
        </div>
    </div>

    <div class="right reveal">
        <div class="panel">
            <h3>Dashboard Overview</h3>

            <div class="feature">
                <h4>Portfolio Profile</h4>
                <p>Menampilkan biodata, skill, dan CV.</p>
            </div>

            <div class="feature">
                <h4>CRUD Produk</h4>
                <p>Tambah, edit, hapus, dan kelola data produk.</p>
            </div>

            <div class="feature">
                <p>Build Your Identity, Manage Your Data.</p>
            </div>
        </div>
    </div>
</section>

<script>
function reveal(){
    const reveals=document.querySelectorAll('.reveal');

    reveals.forEach(el=>{
        const top=el.getBoundingClientRect().top;
        const visible=100;

        if(top < window.innerHeight-visible){
            el.classList.add('active');
        }
    });
}

window.addEventListener('scroll',reveal);
reveal();

function toggleDark(){
    document.body.classList.toggle('dark');
}
</script>

</body>
</html>