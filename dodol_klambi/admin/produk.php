<?php
session_start();
include "../includes/koneksi.php";

// proteksi admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Data Produk</h3>

<a href="tambah_produk.php" class="btn btn-primary mb-3">+ Tambah Produk</a>

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($p = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><img src="../uploads/<?= $p['gambar']; ?>" width="80"></td>
    <td><?= $p['nama']; ?></td>
    <td>Rp <?= number_format($p['harga']); ?></td>
    <td><?= $p['stok']; ?></td>
<td>
    <a href="edit_produk.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus_produk.php?id=<?= $p['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
      
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>

</div>

</body>
</html>