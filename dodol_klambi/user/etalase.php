<?php
session_start();
include "includes/koneksi.php";

// cek login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// hitung keranjang
$jumlah_item = 0;
if(isset($_SESSION['keranjang'])){
    $jumlah_item = array_sum($_SESSION['keranjang']);
}

// search
$keyword = $_GET['keyword'] ?? "";

if($keyword != ""){
    $data = mysqli_query($conn, "SELECT * FROM produk 
    WHERE nama LIKE '%$keyword%' ORDER BY id DESC");
} else {
    $data = mysqli_query($conn,"SELECT * FROM produk ORDER BY id DESC");
}

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dodol Klambi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="etalase.php">
Dodol Klambi
</a>

<div>
<a href="etalase.php" class="btn btn-light btn-sm">Etalase</a>

<a href="keranjang.php" class="btn btn-warning btn-sm">
🛒 (<?= $jumlah_item; ?>)
</a>

<a href="riwayat.php" class="btn btn-info btn-sm">📦</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<!-- SEARCH -->
<div class="container mt-4">

<form method="GET" class="d-flex justify-content-center mb-3">

<div class="input-group" style="max-width:500px;">

<input type="text" name="keyword" class="form-control"
placeholder="Cari baju..." value="<?= $keyword ?>">

<button class="btn btn-primary">🔍</button>

<?php if($keyword != ""){ ?>
<a href="etalase.php" class="btn btn-outline-secondary">✖</a>
<?php } ?>

</div>

</form>

<?php if($keyword != ""){ ?>
<p class="text-center text-muted">
Hasil: <b><?= $keyword ?></b> (<?= $total ?> produk)
</p>
<?php } ?>

<div class="row">

<?php while($p = mysqli_fetch_assoc($data)){ ?>

<div class="col-md-3 mb-4">

<div class="card h-100 shadow-sm border-0">

<img src="uploads/<?= $p['gambar']; ?>" 
class="card-img-top" 
style="height:250px; object-fit:cover;"
onerror="this.src='https://via.placeholder.com/300';">

<div class="card-body text-center">

<h6 class="card-title"><?= $p['nama']; ?></h6>

<p class="text-danger fw-bold">
Rp <?= number_format($p['harga']); ?>
</p>

<small class="text-muted">
Stok: <?= $p['stok']; ?>
</small>

<br><br>

<a href="detail.php?id=<?= $p['id']; ?>" 
class="btn btn-outline-dark btn-sm w-100 mb-1">
Detail
</a>

<?php if($p['stok'] > 0){ ?>
<a href="beli.php?id=<?= $p['id']; ?>" 
class="btn btn-success btn-sm w-100">
Beli
</a>
<?php } else { ?>
<button class="btn btn-secondary btn-sm w-100" disabled>
Stok Habis
</button>
<?php } ?>

</div>

</div>

</div>

<?php } ?>

<?php if($total == 0){ ?>
<div class="col-12">
<div class="alert alert-warning text-center">
Produk tidak ditemukan
</div>
</div>
<?php } ?>

</div>

</div>

</body>
</html>