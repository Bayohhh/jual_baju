<?php
session_start();
include "../includes/koneksi.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");

header("Location: orders.php");
exit;