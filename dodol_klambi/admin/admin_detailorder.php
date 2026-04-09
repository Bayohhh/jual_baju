<?php
session_start();
include "../includes/koneksi.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "
SELECT oi.*, p.nama 
FROM order_items oi
JOIN produk p ON oi.produk_id = p.id
WHERE oi.order_id = $id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Detail Order #<?= $id; ?></h3>

<ul class="list-group">

<?php while($d = mysqli_fetch_assoc($data)){ ?>
<li class="list-group-item">
<?= $d['nama']; ?> - <?= $d['qty']; ?>x
</li>
<?php } ?>

</ul>

<br>
<a href="orders.php" class="btn btn-secondary">Kembali</a>

</div>

</body>
</html>