<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/transaksi.php";

$transaksi = new Transaksi();
$barang = $transaksi->barang();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h3>Tambah Transaksi</h3>
</div>

<div class="card-body">

<form action="../../controllers/transaksicontroller.php" method="POST">

<div class="mb-3">

<label>Barang</label>

<select
name="id_barang"
class="form-select"
required>

<option value="">-- Pilih Barang --</option>

<?php
while($row = $barang->fetch_assoc()){
?>

<option value="<?= $row['id_barang']; ?>">
<?= $row['nama_barang']; ?>
</option>

<?php
}
?>

</select>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jenis Transaksi</label>

<select
name="jenis"
class="form-select"
required>

<option value="masuk">Masuk</option>
<option value="keluar">Keluar</option>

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