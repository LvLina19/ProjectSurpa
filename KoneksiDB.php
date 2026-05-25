<?php
//membuat koneksi ke mysql
function koneksiAkademik(){
    $con = mysqli_connect("localhost","root","","projectsurpa");
    return $con;
}
?>
