<?php
include_once 'Models/Paket_model.php';

class Paket{
    var $db;
    function __construct(){
        $this->db = new Paket_model();
    }
    function index(){
        $data = $this->db->getAllData();
       
        //print_r($data);
        require_once 'layout/header.php';
        require_once 'content/MenuPaket.php';
        // require_once 'layout/footer.php';
    }
    function viewTambahData(){
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        require_once 'Views/TambahPaket.php';
        // require_once 'layout/footer.php';
    }
    function tambahData($data){
        $this->db->tambahData($data);
    }
    function Dashboard(){
        $con=$this->db->getConnection();
        $tampilPaket = $this->db->getAllData();
        $paket= $this->db->getPaketMasuk();
        $paketKeluar=$this->db->getPaketKeluar();
        $paketBelum=$this->db->getPaketDiterima();
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/MenuPaket.php';
        // require_once 'layout/footer.php';
    }
    function Diterima(){
        // $data = $this->db->getAllData();
        $con=$this->db->getConnection();
        $tampilPaket = $this->db->getAllData();
        $paket= $this->db->getPaketMasuk();
        $paketKeluar=$this->db->getPaketKeluar();
        $paketBelum=$this->db->getPaketDiterima();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/PaketDiterima.php';
        // require_once 'layout/footer.php';
    }
    function BelumDiterima(){
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/PaketBelumDiterima.php';
        // require_once 'layout/footer.php';
    }
    function Masuk(){
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/PaketMasuk.php';
        // require_once 'layout/footer.php';
    }
    function History(){
        // $data = $this->db->getAllData();
        $con=$this->db->getConnection();
        $tampilPaket = $this->db->getAllData();
        $paket= $this->db->getPaketMasuk();
        $paketKeluar=$this->db->getPaketKeluar();
        $paketBelum=$this->db->getPaketDiterima();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/History.php';
        // require_once 'layout/footer.php';
    }
    function Gudang(){
        // $data = $this->db->getAllData();
        $con=$this->db->getConnection();
        $tampilPaket = $this->db->getAllData();
        $paket= $this->db->getPaketMasuk();
        $paketKeluar=$this->db->getPaketKeluar();
        $paketBelum=$this->db->getPaketDiterima();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/PaketDiGudang.php';
        // require_once 'layout/footer.php';
    }
    function editData($data, $id_paket){
        $this->db->editData($data, $id_paket);
    }
    function viewEditData(){
        $id_paket = $_GET['id_paket'];
        $data = $this->db->getAllDataByID($id_paket);
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'Views/EditPaket.php';
        // require_once 'layout/footer.php';
    }
    function hapus(){
        $id = $_GET['id_paket'];
        $this->db->hapusData($id);
    }
//     public function cari (){
//         $data = $this->db->cariData();
//         require_once 'content/MenuPaket.php';
//     }
}
?>