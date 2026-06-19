<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Produk</title>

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
    color:#fff;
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
    background:rgba(20,20,20,.8);
    border-bottom:1px solid #2a2a2a;
}

.logo{
    font-size:22px;
    font-weight:700;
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

body.dark .menu a,
body.dark .logo{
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

/* CONTAINER */
.container{
    width:88%;
    max-width:1100px;
    margin:28px auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h1{
    font-size:30px;
}

.btn{
    text-decoration:none;
    padding:11px 18px;
    border-radius:999px;
    background:#0071e3;
    color:white;
    font-size:14px;
    font-weight:500;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-2px);
}

/* CARD */
.card{
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(20px);
    border:1px solid #ececec;
    border-radius:22px;
    padding:20px;
    box-shadow:0 8px 24px rgba(0,0,0,.05);
    overflow-x:auto;
}

body.dark .card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.1);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f3f4f6;
    padding:13px;
    font-size:14px;
    font-weight:600;
}

body.dark th{
    background:#1b1b1b;
}

td{
    padding:13px;
    font-size:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

body.dark td{
    border-bottom:1px solid #2a2a2a;
}

tr:hover{
    background:#fafafa;
}

body.dark tr:hover{
    background:#181818;
}

.action{
    display:flex;
    justify-content:center;
    gap:8px;
}

.edit,.hapus{
    padding:7px 12px;
    border-radius:10px;
    color:white;
    text-decoration:none;
    font-size:13px;
    transition:.3s;
}

.edit{
    background:#0071e3;
}

.hapus{
    background:#ef4444;
}

.edit:hover,.hapus:hover{
    transform:translateY(-2px);
}

/* MOBILE */
@media(max-width:900px){
    .menu a{
        display:none;
    }

    .header{
        flex-direction:column;
        gap:16px;
        text-align:center;
    }

    .header h1{
        font-size:26px;
    }

    table{
        min-width:700px;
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

    <div class="header">
        <h1>Data Produk</h1>
        <a href="tambah.php" class="btn">+ Tambah Data</a>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php while($d = mysqli_fetch_array($data)){ ?>
            <tr>
                <td><?= $d['id']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td>Rp <?= number_format($d['harga']); ?></td>
                <td><?= $d['stok']; ?></td>
                <td>
                    <div class="action">
                        <a class="edit" href="edit.php?id=<?= $d['id']; ?>">
                            Edit
                        </a>

                        <a class="hapus"
                           href="hapus.php?id=<?= $d['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>