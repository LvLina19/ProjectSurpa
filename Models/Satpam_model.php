<?php
include 'Core/Database_Satpam.php';
class Satpam_model extends Database_Satpam
{
    private $db;
    function __construct()
    {
        $this->db = new Database_Satpam();
    }
    function getAllData()
    {
        $query = "SELECT * FROM satpam ORDER BY kode_satpam DESC";
        $data = $this->db->execute($query);
        return $data;
    }
    function tambahDataSatpam($data)
    {
        $col = ['kode_satpam', 'nama_satpam', 'password'];
        $status = $this->db->insert('satpam', $col, $data);
        if ($status) {
            echo "<script>
            alert('Data Berhasil Ditambahkan!');
            window.location.href = 'loginSatpam.php';
            </script>";
        } else {
            echo "<script>
            alert('Data Gagal Ditambahkan!');
            window.location.href = 'loginSatpam.php';
            </script>";
        }
    } 

}
