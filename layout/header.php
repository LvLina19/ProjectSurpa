<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Paket Kampus</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">


        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <div class="center">
                <br>
                <img src="img/pcr.png" alt="Logo pcr" width="200px"><br><br><br><br>
                <img src="img/user.png" alt="Logo user" width="100px"><br>
                <a class="sidebar-brand d-flex align-items-center justify-content-center">
                    <span><?php
                            session_start();
                            // Fix: Cek apakah session 'nama' ada sebelum di-echo
                            echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Guest';
                            ?></span>

                    <span><?php
                            // Fix: Cek apakah session 'kode' ada sebelum di-echo
                            echo isset($_SESSION['kode']) ? htmlspecialchars($_SESSION['kode']) : '';
                            ?></span>
                </a>
                <style>
                    .center {
                        text-align: center;
                    }

                    .sidebar-brand {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                    }

                    .sidebar-brand span {
                        display: block;
                    }
                </style>
            </div>
            <style>
                .center {
                    text-align: center;
                }
            </style>

            <!-- Divider -->
            <br>
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=Dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Paket Hari Ini</span></a>
            </li>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Menu Paket</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">

                        <a class="collapse-item" href="index.php?page=TambahPaket">Tambah Paket</a>
                        <a class="collapse-item" href="index.php?page=PaketMasuk">Paket Masuk</a>
                        <a class="collapse-item" href="index.php?page=PaketDiterima">Paket Diterima</a>
                        <a class="collapse-item" href="index.php?page=PaketBelumDiterima">Paket Belum Diterima</a>
                        <a class="collapse-item" href="index.php?page=PaketDiGudang">Paket Di Gudang</a>
                    </div>
                </div>
            </li>
            <!-- Nav Item - Pages History -->
            <li class="nav-item">
                <div lass="bg-white py-2 collapse-inner rounded">
                    <a class="nav-link" href="index.php?page=History">
                        <i class="fas fa-fw fa-history"></i>
                        <span>History</span>
                    </a>
                </div>
            </li>

            <!-- Nav Item - Log Out -->
            <li class="nav-item ">
                <div class="nav-link"></div>
                <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-white-400"></i>
                    Logout
                </a>
                <!-- Logout Modal-->
                <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Yakin ingin keluar?</h5>
                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">Anda akan meninggalkan dan mengakhiri sesi ini!.</div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                <a class="btn btn-primary" href="loginSatpam.php">Keluar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
        <!-- End of Sidebar -->

        <!-- Bootstrap core JavaScript-->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="js/sb-admin-2.min.js"></script>

        <!-- Page level plugins -->
        <script src="vendor/chart.js/Chart.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="js/demo/chart-area-demo.js"></script>
        <script src="js/demo/chart-pie-demo.js"></script>