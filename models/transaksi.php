<?php
require_once __DIR__ . "/../config/database.php";

class Transaksi{

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function tampil($keyword = ""){

    $sql = "SELECT transaksi.*, barang.nama_barang
            FROM transaksi
            INNER JOIN barang
            ON transaksi.id_barang = barang.id_barang";

    if($keyword != ""){
        $sql .= " WHERE barang.nama_barang LIKE '%$keyword%'
                  OR transaksi.tanggal LIKE '%$keyword%'
                  OR transaksi.jumlah LIKE '%$keyword%'
                  OR transaksi.jenis LIKE '%$keyword%'";
    }

    $sql .= " ORDER BY transaksi.id_transaksi DESC";

    return $this->conn->query($sql);
    }

    public function barang(){

        $sql = "SELECT * FROM barang";

        return $this->conn->query($sql);
    }

    public function tambah($id_barang,$tanggal,$jumlah,$jenis){

        $sql = "INSERT INTO transaksi
                (id_barang,tanggal,jumlah,jenis)
                VALUES
                ('$id_barang','$tanggal','$jumlah','$jenis')";

        $this->conn->query($sql);

        if($jenis == "masuk"){

            $update = "UPDATE barang
                       SET stok = stok + $jumlah
                       WHERE id_barang='$id_barang'";

        }else{

            $update = "UPDATE barang
                       SET stok = stok - $jumlah
                       WHERE id_barang='$id_barang'";

        }

        return $this->conn->query($update);
    }

    public function tampilById($id){

        $sql = "SELECT * FROM transaksi
                WHERE id_transaksi='$id'";

        return $this->conn->query($sql);
    }

    public function edit($id_transaksi,$id_barang,$tanggal,$jumlah,$jenis){

        $sql = "UPDATE transaksi SET
            id_barang='$id_barang',
            tanggal='$tanggal',
            jumlah='$jumlah',
            jenis='$jenis'
            WHERE id_transaksi='$id_transaksi'";

    return $this->conn->query($sql);
    }

    public function hapus($id){

    $data = $this->conn->query("SELECT * FROM transaksi WHERE id_transaksi='$id'");
    $row = $data->fetch_assoc();

    if($row['jenis'] == "masuk"){
        $this->conn->query("UPDATE barang
                            SET stok = stok - {$row['jumlah']}
                            WHERE id_barang='{$row['id_barang']}'");
    }else{
        $this->conn->query("UPDATE barang
                            SET stok = stok + {$row['jumlah']}
                            WHERE id_barang='{$row['id_barang']}'");
    }

    $sql = "DELETE FROM transaksi WHERE id_transaksi='$id'";

    return $this->conn->query($sql);
    }
}
?>