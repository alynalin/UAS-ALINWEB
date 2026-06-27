<?php

require_once "../../models/kategori.php";

$kategori = new Kategori();

$kategori->hapus($_GET['id']);

header("Location: index.php");

?>