<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

require_once "../../models/kategori.php";

$kategori = new Kategori();

$keyword = "";

if(isset($_GET['keyword'])){
    $keyword = $_GET['keyword'];
}

$data = $kategori->tampil($keyword);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Data Kategori</h2>

    <a href="../../dashboard.php" class="btn btn-secondary mb-3">Dashboard</a>

    <a href="tambah.php" class="btn btn-primary mb-3">
        + Tambah Kategori
    </a>
    
    <form method="GET" class="mb-3">

<div class="input-group">

<input
type="text"
name="keyword"
class="form-control"
placeholder="Cari nama kategori..."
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
                <th width="10%">No</th>
                <th>Nama Kategori</th>
                <th width="25%">Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        while($row = $data->fetch_assoc()){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_kategori']; ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id_kategori']; ?>"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="hapus.php?id=<?= $row['id_kategori']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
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