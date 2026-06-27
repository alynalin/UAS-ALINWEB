<?php

require_once "../models/transaksi.php";

$transaksi = new Transaksi();

if(isset($_POST['tambah'])){

    $transaksi->tambah(
        $_POST['id_barang'],
        $_POST['tanggal'],
        $_POST['jumlah'],
        $_POST['jenis']
    );

    header("Location: ../views/transaksi/index.php");
}

if(isset($_POST['edit'])){

    $transaksi->edit(
        $_POST['id_transaksi'],
        $_POST['id_barang'],
        $_POST['tanggal'],
        $_POST['jumlah'],
        $_POST['jenis']
    );

    header("Location: ../views/transaksi/index.php");
}
?>