<?php 
session_start();
include ('cruduser.php');
$kode_satpam = $_POST['kode_satpam'];
$password = $_POST['password'];

if(otentik($kode_satpam, $password)){
    //Set variabel sesi
    $_SESSION['kode_satpam'] = $kode_satpam;
    $dataUser = array(); // deklarasi var array
    $dataUser = cariUserDariUsername($kode_satpam); // mencari user (nama)
    $_SESSION['kode'] = $dataUser['kode_satpam'];
    $_SESSION['nama'] = $dataUser['nama_satpam'];
    header("Location: index.php?page=Dashboard");
} else { 
    header("Location: loginSatpam.php");
}
?>