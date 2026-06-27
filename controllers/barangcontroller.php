<?php

require_once "../models/barang.php";

$barang = new Barang();

if(isset($_POST['tambah'])){

    $barang->tambah(
        $_POST['nama_barang'],
        $_POST['harga'],
        $_POST['stok'],
        $_POST['id_kategori']
    );

    header("Location: ../views/barang/index.php");
}

if(isset($_POST['edit'])){

    $barang->edit(
        $_POST['id_barang'],
        $_POST['nama_barang'],
        $_POST['harga'],
        $_POST['stok'],
        $_POST['id_kategori']
    );

    header("Location: ../views/barang/index.php");
}
?>