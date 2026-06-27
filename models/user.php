<?php
require_once __DIR__ . "/../config/database.php";

class User{

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function register($nama, $username, $password){

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user(nama, username, password)
                VALUES('$nama','$username','$password')";

        return $this->conn->query($sql);
    }

    public function login($username, $password){

        $sql = "SELECT * FROM user WHERE username='$username'";
        $result = $this->conn->query($sql);

        if($result->num_rows > 0){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){
                return $user;
            }

        }

        return false;
    }

}
?>