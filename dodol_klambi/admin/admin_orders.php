<?php
session_start();
include "../includes/koneksi.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($conn, "
SELECT orders.*, users.nama 
FROM orders 
JOIN users ON orders.user_id = users.id 
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3>Data Pesanan</h3>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>User</th>
<th>Total</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($o = mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $o['id']; ?></td>
<td><?= $o['nama']; ?></td>
<td>Rp <?= number_format($o['total']); ?></td>
<td><?= $o['status']; ?></td>
<td>
    <a href="detail_order.php?id=<?= $o['id']; ?>" class="btn btn-info btn-sm">Detail</a>

    <a href="ubah_status.php?id=<?= $o['id']; ?>&status=diproses" class="btn btn-warning btn-sm">
    Diproses
    </a>

    <a href="ubah_status.php?id=<?= $o['id']; ?>&status=selesai" class="btn btn-success btn-sm">
    Selesai
    </a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>