<?php
session_start();
include "includes/koneksi.php";

// cek login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// ambil keranjang
$keranjang = $_SESSION['keranjang'] ?? [];

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="etalase.php">←</a>

<span class="navbar-text text-white">
Keranjang Belanja
</span>

<a href="etalase.php" class="btn btn-light btn-sm">
Etalase
</a>

</div>
</nav>

<div class="container mt-4">

<?php if(empty($keranjang)){ ?>
<div class="alert alert-warning text-center">
Keranjang masih kosong
</div>

<div class="text-center">
<a href="etalase.php" class="btn btn-primary">Belanja Sekarang</a>
</div>

<?php } else { ?>

<table class="table table-bordered bg-white shadow-sm">

<thead class="table-dark">
<tr>
<th>Gambar</th>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php foreach($keranjang as $id => $qty): 

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($data);

$subtotal = $p['harga'] * $qty;
$total += $subtotal;
?>

<tr>
<td width="100">
<img src="uploads/<?= $p['gambar']; ?>" 
width="80"
onerror="this.src='https://via.placeholder.com/80';">
</td>

<td><?= $p['nama']; ?></td>

<td>Rp <?= number_format($p['harga']); ?></td>

<td>

<a href="update_keranjang.php?id=<?= $id ?>&aksi=kurang" 
class="btn btn-sm btn-outline-dark">-</a>

<span class="mx-2"><?= $qty ?></span>

<a href="update_keranjang.php?id=<?= $id ?>&aksi=tambah" 
class="btn btn-sm btn-outline-dark">+</a>

</td>

<td>Rp <?= number_format($subtotal); ?></td>

<td>
<a href="hapus_keranjang.php?id=<?= $id ?>" 
class="btn btn-sm btn-danger">
Hapus
</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<!-- TOTAL -->
<div class="d-flex justify-content-between align-items-center">

<h4>Total: Rp <?= number_format($total); ?></h4>

<div>
<a href="etalase.php" class="btn btn-secondary">
← Belanja Lagi
</a>

<a href="checkout.php" class="btn btn-success">
Checkout →
</a>
</div>

</div>

<?php } ?>

</div>

</body>
</html>