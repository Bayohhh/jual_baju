<?php
session_start();

$id = (int) $_GET['id'];

if(isset($_SESSION['keranjang'][$id])){

    $_SESSION['keranjang'][$id] -= 1;

    if($_SESSION['keranjang'][$id] <= 0){
        unset($_SESSION['keranjang'][$id]);
    }
}

header("Location: keranjang.php");
exit;