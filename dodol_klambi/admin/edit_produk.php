<?php
session_start();
include "../includes/koneksi.php";

// proteksi admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

// ambil data lama
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($data);

// proses update
if(isset($_POST['update'])){

    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    // kalau upload gambar baru
    if($gambar != ""){
        move_uploaded_file($tmp, "../uploads/".$gambar);

        mysqli_query($conn, "UPDATE produk SET
            nama='$nama',
            harga='$harga',
            stok='$stok',
            gambar='$gambar'
            WHERE id='$id'
        ");
    } else {
        // kalau tidak ganti gambar
        mysqli_query($conn, "UPDATE produk SET
            nama='$nama',
            harga='$harga',
            stok='$stok'
            WHERE id='$id'
        ");
    }

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h3>Edit Produk</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="nama" class="form-control mb-2" value="<?= $p['nama']; ?>" required>

<input type="number" name="harga" class="form-control mb-2" value="<?= $p['harga']; ?>" required>

<input type="number" name="stok" class="form-control mb-2" value="<?= $p['stok']; ?>" required>

<p>Gambar saat ini:</p>
<img src="../uploads/<?= $p['gambar']; ?>" width="120" class="mb-2">

<input type="file" name="gambar" class="form-control mb-2">

<small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>

<br><br>

<button name="update" class="btn btn-success">Update</button>

</form>

<a href="produk.php" class="btn btn-secondary mt-2">← Kembali</a>

</div>

</body>
</html>