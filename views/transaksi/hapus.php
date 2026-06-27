<?php

require_once "../../models/transaksi.php";

$transaksi = new Transaksi();

$transaksi->hapus($_GET['id']);

header("Location: index.php");

?>