<?php
require_once __DIR__ . "/../config/database.php";

class Barang{

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function tampil($keyword = ""){

    $sql = "SELECT barang.*, kategori.nama_kategori
            FROM barang
            INNER JOIN kategori
            ON barang.id_kategori = kategori.id_kategori";

    if($keyword != ""){
        $sql .= " WHERE barang.nama_barang LIKE '%$keyword%'
                  OR kategori.nama_kategori LIKE '%$keyword%'
                  OR barang.harga LIKE '%$keyword%'
                  OR barang.stok LIKE '%$keyword%'";
    }

    return $this->conn->query($sql);
    }

    public function kategori(){

        $sql = "SELECT * FROM kategori";

        return $this->conn->query($sql);
    }

    public function tambah($nama,$harga,$stok,$kategori){

        $sql = "INSERT INTO barang
                (nama_barang,harga,stok,id_kategori)
                VALUES
                ('$nama','$harga','$stok','$kategori')";

        return $this->conn->query($sql);
    }

    public function tampilById($id){

        $sql = "SELECT * FROM barang
                WHERE id_barang='$id'";

        return $this->conn->query($sql);
    }

    public function edit($id,$nama,$harga,$stok,$kategori){

        $sql = "UPDATE barang
                SET
                nama_barang='$nama',
                harga='$harga',
                stok='$stok',
                id_kategori='$kategori'
                WHERE id_barang='$id'";

        return $this->conn->query($sql);
    }

    public function hapus($id){

        $sql = "DELETE FROM barang
                WHERE id_barang='$id'";

        return $this->conn->query($sql);
    }

}
?>