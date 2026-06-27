<?php
require_once "../models/kategori.php";

$kategori = new Kategori();

if(isset($_POST['tambah'])){

    $kategori->tambah($_POST['nama_kategori']);

    header("Location: ../views/kategori/index.php");
}

if(isset($_POST['edit'])){

    $kategori->edit(
        $_POST['id_kategori'],
        $_POST['nama_kategori']
    );

    header("Location: ../views/kategori/index.php");
}
?>