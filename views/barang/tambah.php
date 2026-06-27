<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/barang.php";

$barang = new Barang();
$kategori = $barang->kategori();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h3>Tambah Barang</h3>
</div>

<div class="card-body">

<form action="../../controllers/barangcontroller.php" method="POST">

<div class="mb-3">
<label>Nama Barang</label>
<input
type="text"
name="nama_barang"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Harga</label>
<input
type="number"
name="harga"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Stok</label>
<input
type="number"
name="stok"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Kategori</label>

<select
name="id_kategori"
class="form-select"
required>

<option value="">-- Pilih Kategori --</option>

<?php
while($row = $kategori->fetch_assoc()){
?>

<option value="<?= $row['id_kategori']; ?>">
<?= $row['nama_kategori']; ?>
</option>

<?php
}
?>

</select>

</div>

<button
type="submit"
name="tambah"
class="btn btn-success">

Simpan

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