<?php
include_once 'Models/Satpam_model.php';

class Satpam{
    var $db;
    function __construct(){
        $this->db = new Satpam_model();
    }
    function tambahDataSatpam($data){
        $this->db->tambahDataSatpam($data);
    }
    function login(){
        // $data = $this->db->getAllData();
        require_once 'loginSatpam.php';
    }
}
?>