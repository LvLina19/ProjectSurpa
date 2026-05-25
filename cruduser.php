<?php 
include ('KoneksiDB.php');

//mencari data berdasar username
//jika ada, hasil array dengan indeks berupa nama field
//jika tidak ada hasil berupa nilai null
function cariUserDariUsername($kode_satpam){
    $koneksi = koneksiAkademik();
    $sql = "SELECT * FROM satpam WHERE kode_satpam='$kode_satpam'";
    $hasil = mysqli_query($koneksi, $sql);
    if(mysqli_num_rows($hasil) > 0){
        $baris = mysqli_fetch_assoc($hasil);
        $data['kode_satpam'] = $baris['kode_satpam'];
        $data['password'] = $baris['password'];
        $data['nama_satpam'] = $baris['nama_satpam'];
        return $data;
    }else {
        mysqli_close($koneksi);
        return null;
    }
}
//memeriksa otentikasi user berdasarkan username dan password
//jika user dinyatakan otentik, hasil fungsi = true
// sebaliknya hasil fungsi = false
function otentik($kode_satpam, $password){
    $datauser = array();
    $pwdmd5 = $password;
    $datauser = cariUserDariUsername($kode_satpam);
    if($datauser != NULL){
        if($pwdmd5 == $datauser['password']){
            return true;
        } else {
            return false;
        }
    }
}
?>