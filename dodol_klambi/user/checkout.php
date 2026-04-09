<?php
session_start();
include "includes/koneksi.php";

// proteksi login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// cek keranjang
if(!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])){
    echo "<script>alert('Keranjang kosong'); window.location='etalase.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$tanggal = date("Y-m-d");
$total = 0;

// hitung total
foreach($_SESSION['keranjang'] as $id => $qty){
    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $p = mysqli_fetch_assoc($q);

    $total += $p['harga'] * $qty;
}

// simpan ke orders
mysqli_query($conn, "INSERT INTO orders (user_id, tanggal, total) VALUES ('$user_id','$tanggal','$total')");

$order_id = mysqli_insert_id($conn);

// simpan detail + kurangi stok
foreach($_SESSION['keranjang'] as $id => $qty){

    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $p = mysqli_fetch_assoc($q);

    // simpan ke order_items
    mysqli_query($conn, "INSERT INTO order_items (order_id, produk_id, qty, harga)
    VALUES ('$order_id','$id','$qty','".$p['harga']."')");

    // kurangi stok
    mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id=$id");
}

// kosongkan keranjang
unset($_SESSION['keranjang']);

echo "<script>
alert('Checkout berhasil!');
window.location='riwayat.php';
</script>";