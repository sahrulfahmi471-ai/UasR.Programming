<?php

$host="localhost";
$user="root";
$password="";
$database="db_project";

$koneksi=mysqli_connect(
$host,
$user,
$password,
$database
);

if(!$koneksi){

die("Koneksi gagal");

}

?>