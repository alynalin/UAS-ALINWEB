<?php

require_once "../../models/kategori.php";

$kategori = new Kategori();

$data = $kategori->tampilById($_GET['id']);

$row = $data->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">

<h3>Edit Kategori</h3>

</div>

<div class="card-body">

<form action="../../controllers/kategoricontroller.php" method="POST">

<input
type="hidden"
name="id_kategori"
value="<?= $row['id_kategori']; ?>">

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
value="<?= $row['nama_kategori']; ?>"
required>

</div>

<button
type="submit"
name="edit"
class="btn btn-warning">

Update

</button>

<a href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>