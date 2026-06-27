<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/barang.php";

$barang = new Barang();

$data = $barang->tampilById($_GET['id']);
$row = $data->fetch_assoc();

$kategori = $barang->kategori();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h3>Edit Barang</h3>
</div>

<div class="card-body">

<form action="../../controllers/barangcontroller.php" method="POST">

<input
type="hidden"
name="id_barang"
value="<?= $row['id_barang']; ?>">

<div class="mb-3">
<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
value="<?= $row['nama_barang']; ?>"
required>

</div>

<div class="mb-3">
<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $row['harga']; ?>"
required>

</div>

<div class="mb-3">
<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok']; ?>"
required>

</div>

<div class="mb-3">
<label>Kategori</label>

<select
name="id_kategori"
class="form-select">

<?php
while($k = $kategori->fetch_assoc()){
?>

<option
value="<?= $k['id_kategori']; ?>"
<?= ($k['id_kategori']==$row['id_kategori'])?'selected':''; ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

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