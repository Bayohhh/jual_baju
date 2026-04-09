<?php
session_start();

$id = $_GET['id'];

// kalau belum ada keranjang
if(!isset($_SESSION['keranjang'])){
    $_SESSION['keranjang'] = [];
}

// kalau produk sudah ada → tambah qty
if(isset($_SESSION['keranjang'][$id])){
    $_SESSION['keranjang'][$id]++;
} else {
    $_SESSION['keranjang'][$id] = 1;
}

header("Location: keranjang.php");
exit;