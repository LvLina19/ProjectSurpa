<?php
include_once 'Models/Penerima_model.php';

class Penerima{
    var $db;
    function __construct(){
        $this->db = new Penerima_model();
    }
    function index(){
        $data = $this->db->getAllData();
       
        //print_r($data);
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'content/MenuPaket.php';
        // require_once 'layout/footer.php';
    }
    function viewTambahPenerima(){
        // $data = $this->db->getAllData();
        require_once 'layout/header.php';
        // require_once 'Views/navBar.php';
        require_once 'Views/Tambah_Penerima.php';
        // require_once 'layout/footer.php';
    }
    function tambahDataPenerima($data){
        $this->db->tambahData($data);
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
    function editData($data, $id_paket){
        $this->db->editData($data, $id_paket);
    }
    
}
?>