<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/transaksi.php";

$transaksi = new Transaksi();

$keyword = "";

if(isset($_GET['keyword'])){
    $keyword = $_GET['keyword'];
}

$data = $transaksi->tampil($keyword);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Data Transaksi</h2>

    <a href="../../dashboard.php" class="btn btn-secondary mb-3">
        Dashboard
    </a>

    <a href="tambah.php" class="btn btn-primary mb-3">
        + Tambah Transaksi
    </a>

    <form method="GET" class="mb-3">

<div class="input-group">

<input
type="text"
name="keyword"
class="form-control"
placeholder="Cari nama barang, tanggal, jumlah, atau jenis..."
value="<?= $keyword; ?>">

<button
type="submit"
class="btn btn-primary">

Cari

</button>

<a
href="index.php"
class="btn btn-secondary">

Reset

</a>

</div>

</form>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>Nama Barang</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Jenis</th>
            <th>Aksi</th>

        </tr>

        </thead>

        <tbody>

        <?php

        $no=1;

        while($row=$data->fetch_assoc()){

        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_barang']; ?></td>

            <td><?= $row['tanggal']; ?></td>

            <td><?= $row['jumlah']; ?></td>

            <td><?= $row['jenis']; ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id_transaksi']; ?>"
                class="btn btn-warning btn-sm">
                Edit
                </a>

                <a href="hapus.php?id=<?= $row['id_transaksi']; ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus transaksi?')">
                Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>