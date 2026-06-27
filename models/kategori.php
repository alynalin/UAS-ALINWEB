<?php
require_once __DIR__ . "/../config/database.php";

class Kategori{

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function tampil($keyword = ""){

    $sql = "SELECT * FROM kategori";

    if($keyword != ""){
        $sql .= " WHERE nama_kategori LIKE '%$keyword%'";
    }

    return $this->conn->query($sql);
    }

    public function tambah($nama_kategori){
        $sql = "INSERT INTO kategori(nama_kategori)
                VALUES('$nama_kategori')";
        return $this->conn->query($sql);
    }

    public function tampilById($id){
        $sql = "SELECT * FROM kategori
                WHERE id_kategori='$id'";
        return $this->conn->query($sql);
    }

    public function edit($id,$nama_kategori){
        $sql = "UPDATE kategori
                SET nama_kategori='$nama_kategori'
                WHERE id_kategori='$id'";
        return $this->conn->query($sql);
    }

    public function hapus($id){
        $sql = "DELETE FROM kategori
                WHERE id_kategori='$id'";
        return $this->conn->query($sql);
    }

}
?>