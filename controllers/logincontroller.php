<?php
session_start();

require_once "../models/user.php";

$user = new User();

if(isset($_POST['register'])){

    $user->register(
        $_POST['nama'],
        $_POST['username'],
        $_POST['password']
    );

    header("Location: ../login.php");
}

if(isset($_POST['login'])){

    $login = $user->login(
        $_POST['username'],
        $_POST['password']
    );

    if($login){

        $_SESSION['login'] = true;
        $_SESSION['nama'] = $login['nama'];

        header("Location: ../dashboard.php");

    }else{

        echo "<script>
        alert('Username atau Password Salah');
        window.location='../login.php';
        </script>";

    }

}
?>