<?php
include 'Core/Database_Penerima.php';
class Penerima_model extends Database_penerima
{
    private $db;
    function __construct()
    {
        $this->db = new Database_penerima();
    }
    function getAllData()
    {
        $query = "SELECT * FROM penerima ORDER BY nama_penerima DESC";
        $data = $this->db->execute($query);
        return $data;
    }
    function tambahData($data)
    {
        $col = ['nama_penerima', 'no_hp'];
        $status = $this->db->insert('penerima', $col, $data);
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
            window.location.href = 'index.php';
            </script>";
        } else {
            echo "<script>
            alert('Data Gagal DiUpdate!');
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
            window.location.href = 'index.php';
            </script>";
        }else {
            echo "<script>
            alert('Data Gagal Dihapus!');
            </script>";
        }
    }

}
