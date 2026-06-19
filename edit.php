<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM barang WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $harga = str_replace(
        ['Rp ','.',','],
        ['','',''],
        $_POST['harga']
    );

    mysqli_query(
        $koneksi,
        "UPDATE barang SET
        nama_barang='$_POST[nama]',
        harga='$harga',
        stok='$_POST[stok]'
        WHERE id='$id'"
    );

    header("location:barang.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Produk</title>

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
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    transition:.3s;
}

body.dark{
    background:#111;
    color:white;
}

.card{
    width:100%;
    max-width:460px;
    background:rgba(255,255,255,.8);
    backdrop-filter:blur(20px);
    border:1px solid #ececec;
    border-radius:26px;
    padding:28px;
    box-shadow:0 8px 28px rgba(0,0,0,.05);
}

body.dark .card{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.08);
}

.header{
    text-align:center;
    margin-bottom:28px;
}

.icon{
    width:70px;
    height:70px;
    margin:auto;
    border-radius:50%;
    background:#f3f4f6;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:#0071e3;
    margin-bottom:16px;
}

body.dark .icon{
    background:#1c1c1c;
}

.header h1{
    font-size:26px;
    margin-bottom:8px;
}

.header p{
    color:#6e6e73;
    font-size:14px;
}

body.dark .header p{
    color:#c0c0c0;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:500;
}

.input-box{
    position:relative;
}

.input-box i{
    position:absolute;
    left:14px;
    top:15px;
    color:#999;
}

.input-box input{
    width:100%;
    padding:14px 14px 14px 42px;
    border-radius:14px;
    border:1px solid #ddd;
    outline:none;
    font-size:14px;
    background:white;
    transition:.3s;
}

body.dark .input-box input{
    background:#1c1c1c;
    border:1px solid #2a2a2a;
    color:white;
}

.input-box input:focus{
    border-color:#0071e3;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:#0071e3;
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
}

.actions{
    margin-top:16px;
    display:flex;
    gap:10px;
}

.back{
    flex:1;
    text-align:center;
    text-decoration:none;
    padding:14px;
    border-radius:14px;
    border:1px solid #ddd;
    color:#333;
    font-size:14px;
    transition:.3s;
}

body.dark .back{
    border:1px solid #2a2a2a;
    color:white;
}

.back:hover{
    background:#f3f4f6;
}

body.dark .back:hover{
    background:#1c1c1c;
}

.toggle{
    flex:1;
    border:none;
    border-radius:14px;
    background:#111;
    color:white;
    cursor:pointer;
    font-size:14px;
}

body.dark .toggle{
    background:white;
    color:black;
}
</style>
</head>
<body>

<div class="card">

    <div class="header">
        <div class="icon">
            <i class="fa-solid fa-pen-to-square"></i>
        </div>

        <h1>Edit Produk</h1>
        <p>Perbarui informasi produk</p>
    </div>

    <form method="POST">

        <div class="input-group">
            <label>Nama Produk</label>
            <div class="input-box">
                <i class="fa-solid fa-tag"></i>
                <input
                    type="text"
                    name="nama"
                    value="<?= $d['nama_barang']; ?>"
                    required>
            </div>
        </div>

        <div class="input-group">
            <label>Harga</label>
            <div class="input-box">
                <i class="fa-solid fa-money-bill"></i>
                <input
                    type="text"
                    id="harga"
                    name="harga"
                    value="Rp <?= number_format($d['harga'],0,',','.') ?>"
                    required>
            </div>
        </div>

        <div class="input-group">
            <label>Stok</label>
            <div class="input-box">
                <i class="fa-solid fa-cubes"></i>
                <input
                    type="number"
                    name="stok"
                    value="<?= $d['stok']; ?>"
                    required>
            </div>
        </div>

        <button name="update">
            <i class="fa-solid fa-rotate"></i>
            Update Produk
        </button>

        <div class="actions">
            <a href="barang.php" class="back">Kembali</a>
            <button type="button" class="toggle" onclick="toggleDark()">
                Mode
            </button>
        </div>

    </form>

</div>

<script>
function toggleDark(){
    document.body.classList.toggle("dark");
}

const harga = document.getElementById('harga');

harga.addEventListener('keyup', function(){

    let angka = this.value.replace(/[^,\d]/g,'');

    let split = angka.split(',');

    let sisa = split[0].length % 3;

    let rupiah = split[0].substr(0, sisa);

    let ribuan = split[0]
        .substr(sisa)
        .match(/\d{3}/gi);

    if(ribuan){
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined
        ? rupiah + ',' + split[1]
        : rupiah;

    this.value = 'Rp ' + rupiah;
});
</script>

</body>
</html>