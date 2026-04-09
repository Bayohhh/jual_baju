<?php
session_start();
include "includes/koneksi.php";

$id = $_GET['id'];

// ambil data produk
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($data);

// hitung keranjang
$jumlah_item = 0;
if(isset($_SESSION['keranjang'])){
    $jumlah_item = array_sum($_SESSION['keranjang']);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="etalase.php">
Dodol Klambi
</a>

<a href="keranjang.php" class="btn btn-warning">
Keranjang (<?= $jumlah_item; ?>)
</a>

</div>
</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">
    <img src="uploads/<?= $p['gambar']; ?>" class="img-fluid rounded shadow">
</div>

<div class="col-md-6">

    <h3><?= $p['nama']; ?></h3>

    <h4 class="text-danger">
        Rp <?= number_format($p['harga']); ?>
    </h4>

    <p>Stok: <?= $p['stok']; ?></p>

    <a href="beli.php?id=<?= $p['id']; ?>" class="btn btn-success">
        Beli Sekarang
    </a>

    <a href="etalase.php" class="btn btn-secondary">
        Kembali
    </a>

</div>

</div>

</div>

</body>
</html>