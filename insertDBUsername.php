<?php
// panggil koneksi
$con = mysqli_connect("localhost","root","","kampus_elviana1tib");
$username = $_POST['username'];
$password = $_POST['password'];
$nama = $_POST['nama'];

//pengecekkan jika data kosong
if(!empty($username) && !empty($password) && !empty($nama)){
    mysqli_query($con, "INSERT INTO user(username,password,nama)
    VALUES('$username','$password','$nama')");
    echo "<script>
            alert('Data Berhasil Diinput!');
            window.location.href = 'index.php';
            </script>";
    header('location:loginMahasiswa.php'); // arahkan kembali
    
} else{
    header('location:signUp.php');
}
?>