<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Buttons</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">



    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Topbar -->
        <nav class="topbar mb-0 ">
        </nav>
        <!-- End of Topbar -->

        <?php
        $con = mysqli_connect("localhost", "root", "", "projectsurpa");

        // Konfigurasi paginasi
        $limit = 10; // Jumlah rekaman per halaman
        $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
        $start = ($halaman > 1) ? ($halaman * $limit) - $limit : 0;

        // Query untuk mendapatkan total data
        $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM paket WHERE status='BELUM' or status='DiGudang'");
        $total = mysqli_fetch_assoc($result)['total'];
        $pages = ceil($total / $limit);

        // Query untuk mendapatkan data sesuai halaman
        $query = mysqli_query($con, "SELECT * FROM paket WHERE status='BELUM' or status='DiGudang' LIMIT $start, $limit");

        //Data Total Paket
        $get1 = mysqli_query($con, "SELECT * FROM paket");
        $count1 = mysqli_num_rows($get1);

        //Data paket yang sudah diterima
        $get2 = mysqli_query($con, "SELECT * FROM paket WHERE status='SUDAH'");
        $count2 = mysqli_num_rows($get2);

        //Data paket yang sudah diterima
        $get3 = mysqli_query($con, "SELECT * FROM paket WHERE status='BELUM' or status='DiGudang'");
        $count3 = mysqli_num_rows($get3);
        ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">



            <!-- Page Heading -->
            <h1 class="h3 mb-4 text-gray-800">Paket Belum Diterima</h1>

            <div class="row">


                <!-- Pending Requests Card Example -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <a href="index.php?page=PaketBelumDiterima" class="btn ">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Paket Belum Diterima</div>

                                        <div class="row no-gutters align-items-center">
                                            <div class="col-auto">
                                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $count3 ?>
                                                </div>
                                            </div>
                                            <div class="col">

                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-x-square fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <!-- DataTales Example -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Paket</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenis paket</th>
                                    <th>Ekspedisi</th>
                                    <th>Nama Penerima</th>
                                    <th>Waktu Diterima</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>

                            <?php
                            $i = 0;
                            // $query = mysqli_query($con, "SELECT * FROM paket WHERE status='BELUM' or status='DiGudang'");
                            while ($m = mysqli_fetch_array($query)) {
                                $i++;

                            ?>
                                <tr>
                                    <th><?php echo $i; ?></th>
                                    <th><?php print $m['jenis_paket'] ?></th>
                                    <th><?php print $m['jenis_ekspedisi'] ?></th>
                                    <th><?php print $m['nama_penerima'] ?></th>
                                    <th><?php print $m['waktu_terima'] ?></th>
                                    <th>
                                        <?php if ($m['status'] == 'SUDAH') : ?>
                                            <button type="button" class="btn btn-success"><?php echo $m['status']; ?></button>
                                        <?php else : ?>
                                            <button type="button" class="btn btn-danger"><?php echo $m['status']; ?></button>
                                        <?php endif; ?>
                                    </th>
                                    <th><button class="btn btn-warning" onclick="document.location='index.php?page=updateData&id_paket=<?php echo $m['id_paket']; ?>'">
                                            <i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-warning" onclick="document.location='index.php?page=hapus&id_paket=<?php echo $m['id_paket']; ?>'">
                                            <i class="bi bi-trash"></i></button>
                                    </th>
                                </tr>

                            <?php
                            }
                            ?>

                            </tbody>
                        </table>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination">
                                <!-- Link untuk halaman sebelumnya -->
                                <?php if ($halaman > 1) : ?>
                                    <li class="page-item"><a class="page-link" href="?page=PaketBelumDiterima&halaman=<?= $halaman - 1 ?>">Previous</a></li>
                                <?php else : ?>
                                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                <?php endif; ?>

                                <!-- Link untuk halaman -->
                                <?php for ($i = 1; $i <= $pages; $i++) : ?>
                                    <li class="page-item <?= ($halaman == $i) ? 'active' : '' ?>"><a class="page-link" href="?page=PaketBelumDiterima&halaman=<?= $i; ?>"><?= $i; ?></a></li>
                                <?php endfor; ?>

                                <!-- Link untuk halaman berikutnya -->
                                <?php if ($halaman < $pages) : ?>
                                    <li class="page-item"><a class="page-link" href="?page=PaketBelumDiterima&halaman=<?= $halaman + 1 ?>">Next</a></li>
                                <?php else : ?>
                                    <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->



</body>

</html>