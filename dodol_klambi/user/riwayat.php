<?php
session_start();
include "includes/koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<h3>Riwayat Pembelian</h3>

<div class="mb-3">
<a href="etalase.php" class="btn btn-secondary">
⟵
</a>
</div>

<?php while($o = mysqli_fetch_assoc($orders)){ ?>

<div class="card mb-3">
<div class="card-body">

<p><b>Tanggal:</b> <?= $o['tanggal']; ?></p>
<p><b>Total:</b> Rp <?= number_format($o['total']); ?></p>

<ul>
<?php
$id_order = $o['id'];

$items = mysqli_query($conn, "
SELECT oi.*, p.nama 
FROM order_items oi
JOIN produk p ON oi.produk_id = p.id
WHERE oi.order_id = $id_order
");

while($i = mysqli_fetch_assoc($items)){
    echo "<li>{$i['nama']} ({$i['qty']}x)</li>";
}
?>
</ul>

</div>
</div>

<?php } ?>

</div>

</body>
</html>