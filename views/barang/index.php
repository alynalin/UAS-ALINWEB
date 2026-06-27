<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/barang.php";

$barang = new Barang();

$keyword = "";

if(isset($_GET['keyword'])){
    $keyword = $_GET['keyword'];
}

$data = $barang->tampil($keyword);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Data Barang</h2>

    <a href="../../dashboard.php" class="btn btn-secondary mb-3">
        Dashboard
    </a>

    <a href="tambah.php" class="btn btn-primary mb-3">
        + Tambah Barang
    </a>

    <a href="../../report/laporan.php"
    class="btn btn-success mb-3"
    target="_blank">
    Cetak PDF
    </a>
    
    <form method="GET" class="mb-3">

<div class="input-group">

    <input
    type="text"
    name="keyword"
    class="form-control"
    placeholder="Cari nama barang atau kategori..."
    value="<?= $keyword; ?>">

<button
    class="btn btn-primary"
    type="submit">

    Cari

</button>

<a href="index.php"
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
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php

        $no = 1;

        while($row = $data->fetch_assoc()){

        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_barang']; ?></td>

            <td>Rp <?= number_format($row['harga']); ?></td>

            <td><?= $row['stok']; ?></td>

            <td><?= $row['nama_kategori']; ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id_barang']; ?>"
                class="btn btn-warning btn-sm">

                Edit

                </a>

                <a href="hapus.php?id=<?= $row['id_barang']; ?>"
                onclick="return confirm('Yakin ingin menghapus?')"
                class="btn btn-danger btn-sm">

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