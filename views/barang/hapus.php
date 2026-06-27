<?php

require_once "../../models/barang.php";

$barang = new Barang();

$barang->hapus($_GET['id']);

header("Location: index.php");

?>