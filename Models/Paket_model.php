<?php
include 'Core/Database_Paket.php';
class Paket_model extends Database
{
    private $db;
    function __construct()
    {
        $this->db = new Database();
    }
    function getAllData()
    {
        $query = "SELECT * FROM paket ORDER BY id_paket DESC";
        $data = $this->db->execute($query);
        return $data;
    }
    function tambahData($data)
    {
        $col = ['jenis_paket', 'jenis_ekspedisi', 'nama_penerima', 'kode_satpam'];
        $status = $this->db->insert('paket', $col, $data);
        if ($status) {
            echo "<script>
            alert('Data Berhasil Ditambahkan!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        } else {
            echo "<script>
            alert('Data Gagal Ditambahkan!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        }
    }   
    function tambahDataSatpam($data)
    {
        $col = ['kode_satpam', 'nama_satpam', 'password'];
        $status = $this->db->insert('satpam', $col, $data);
        if ($status) {
            echo "<script>
            alert('Data Berhasil Ditambahkan!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        } else {
            echo "<script>
            alert('Data Gagal Ditambahkan!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        }
    }   
    function getAllDataByID($id){

        $id = $this->db->getConnection()->real_escape_string($id);
        $query = "SELECT * FROM paket WHERE id_paket='$id'";
        $data = $this->db->execute($query);
        return isset($data[0]) ? $data[0] : null;
    }
    function editData($data, $id_paket){
        $where = "id_paket='" . $id_paket . "'";
        $col = [
            // 'jenis_paket' => $data['jenis_paket'], 
            // 'jenis_ekspedisi' => $data['jenis_ekspedisi'],
            // 'nama_penerima' => $data['nama_penerima'], 
            // 'kode_satpam' => $data['kode_satpam'], 
            'status' => $data['status']
        ];
        $status = $this->db->update('paket', $col, $where);
        if ($status) {
            echo "<script>
            alert('Data Berhasil DiUpdate!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        } else {
            echo "<script>
            alert('Data Gagal DiUpdate!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        }
    }
    
    function getPaketMasuk()
    {
        $query = "SELECT COUNT(*) AS total FROM PAKET";
        $data = $this->db->execute($query);
        return $data;
    }

    function getPaketDiterima()
    {
        $query = "SELECT COUNT(*) AS total FROM PAKET WHERE status='BELUM'";
        $data = $this->db->execute($query);
        return $data;
    }
    function getPaketKeluar()
    {
        $query = "SELECT COUNT(*) AS total FROM PAKET WHERE status='SUDAH'";
        $data = $this->db->execute($query);
        return $data;
    }
    function hapusData($id){
        // echo $query;
        $where = 'id_paket='.$id;
        $status = $this->db->delete('paket',$where);
        if($status){
            echo "<script>
            alert('Data Berhasil Dihapus!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        }else {
            echo "<script>
            alert('Data Gagal Dihapus!');
            window.location.href = 'index.php?page=Dashboard';
            </script>";
        }
    }

    // public function cariData(){
    //     $cari = $_POST['cari'];
    //     $query = "SELECT * FROM paket WHERE nama_penerima LIKE %:cari%";
    //     $this->db->query($query);
    //     $this->db->bind('cari', "%$cari%");
    //     return $this->db->resultSet();
    // }

}
