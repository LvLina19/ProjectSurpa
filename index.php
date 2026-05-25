<?php
// include "layout/header.php";
require_once 'Controllers/Paket.php';
require_once 'Controllers/Penerima.php';

if (isset($_GET['page']) && $_GET['page'] == "TambahPaket") {
    $controller = new Paket();
    $controller->viewTambahData();
} else if (isset($_GET['page']) && $_GET['page'] == "insertDataPaket") {
    $controller = new Paket();
    $data = [
        'jenis_paket' => $_POST['jenis_paket'],
        'jenis_ekspedisi' => $_POST['jenis_ekspedisi'],
        'nama_penerima' => $_POST['nama_penerima'],
        'kode_satpam' => $_POST['kode_satpam']
    ];
    $controller->tambahData($data);
} else if (isset($_GET['page']) && $_GET['page'] == "updateDataPaket") {
    $controller = new Paket();
    $data = [];
    $data['status'] = $_POST['status'];
    $controller->editData($data, $_POST['id_paket']);
} else if (isset($_GET['page']) && $_GET['page'] == "updateData") {
    $controller = new Paket();
    $controller->viewEditData();
} else if (isset($_GET['page']) && $_GET['page'] == "Dashboard") {
    $controller = new Paket();
    $controller->Dashboard();
} else if (isset($_GET['page']) && $_GET['page'] == "PaketDiterima") {
    $controller = new Paket();
    $controller->Diterima();
} else if (isset($_GET['page']) && $_GET['page'] == "PaketBelumDiterima") {
    $controller = new Paket();
    $controller->BelumDiterima();
} else if (isset($_GET['page']) && $_GET['page'] == "PaketMasuk") {
    $controller = new Paket();
    $controller->Masuk();
} else if (isset($_GET['page']) && $_GET['page'] == "History") {
    $controller = new Paket();
    $controller->History();
} else if (isset($_GET['page']) && $_GET['page'] == "PaketDiGudang") {
    $controller = new Paket();
    $controller->Gudang();
} else if(isset($_GET['page']) && $_GET['page']=="hapus"){
    $controller = new Paket();
    $controller->hapus();
}else if(isset($_GET['page']) && $_GET['page']=="insertUserName"){
    $controller = new Satpam();
    $data = [];
    $data['kode_satpam'] = $_POST['kode_satpam'];
    $data['nama_satpam'] = $_POST['nama_satpam'];
    $data['password'] = $_POST['password'];
    $controller->tambahDataSatpam($data);
} else if (isset($_GET['page']) && $_GET['page'] == "TambahPenerima") {
    $controller = new Penerima();
    $controller->viewTambahPenerima();
}else if (isset($_GET['page']) && $_GET['page'] == "insertDataPenerima") {
    $controller = new Penerima();
    $data['nama_penerima'] = $_POST['nama_penerima'];
    $data['no_hp'] = $_POST['no_hp'];
    // $data = [
    //     'nama_penerima' => $_POST['nama_penerima'],
    //     'no_hp' => $_POST['no_hp']
    // ];
    $controller->tambahDataPenerima($data);
}
else {
    $controller = new Paket();
    $controller->Dashboard();
}

// include "layout/footer.php";
?>
