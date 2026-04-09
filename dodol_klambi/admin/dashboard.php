<?php
session_start();

/* hanya admin boleh masuk */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: ../formdodolan.php");
    exit;
}
?>

<h2>Dashboard Admin</h2>

<p>Halo Admin 😎</p>

<ul>
    <a href="produk.php">Kelola Produk</a>
    <li><a href="tambah_produk.php">Tambah Produk</a></li>
    <li><a href="../logout.php">Logout</a></li>
</ul>
