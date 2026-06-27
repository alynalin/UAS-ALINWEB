<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/transaksi.php";

$transaksi = new Transaksi();

$data = $transaksi->tampilById($_GET['id']);
$row = $data->fetch_assoc();

$barang = $transaksi->barang();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
    <h3>Edit Transaksi</h3>
</div>

<div class="card-body">

<form action="../../controllers/transaksicontroller.php" method="POST">

<input
type="hidden"
name="id_transaksi"
value="<?= $row['id_transaksi']; ?>">

<div class="mb-3">

<label>Barang</label>

<select
name="id_barang"
class="form-select"
required>

<?php
while($b = $barang->fetch_assoc()){
?>

<option
value="<?= $b['id_barang']; ?>"
<?= ($b['id_barang']==$row['id_barang']) ? 'selected' : ''; ?>>

<?= $b['nama_barang']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $row['tanggal']; ?>"
required>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $row['jumlah']; ?>"
required>

</div>

<div class="mb-3">

<label>Jenis Transaksi</label>

<select
name="jenis"
class="form-select">

<option value="masuk"
<?= ($row['jenis']=="masuk") ? 'selected' : ''; ?>>
Masuk
</option>

<option value="keluar"
<?= ($row['jenis']=="keluar") ? 'selected' : ''; ?>>
Keluar
</option>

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