<?php
include 'koneksi.php';

// Register User
if(isset($_POST['regis'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $add = mysqli_query($conn,"insert into tb_user(nama, username, password, level) values('$nama','$username','$password','user')" );
    if($add){
        echo('benar');
        header('location:register.php');
    }else{
        echo'gagal';
        header('location:register.php');
    }
}

?>