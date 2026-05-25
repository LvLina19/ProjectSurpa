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
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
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
            $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM paket ");
            $total = mysqli_fetch_assoc($result)['total'];
            $pages = ceil($total / $limit);

            // Query untuk mendapatkan data sesuai halaman
            $query = mysqli_query($con, "SELECT * FROM paket LIMIT $start, $limit");

            // if (isset($_GET['cari']) && !empty($_GET['keyword'])) {
            //     $keyword = mysqli_real_escape_string($con, $_GET['keyword']);
            //     $query = "SELECT * FROM paket WHERE nama_penerima LIKE '%$keyword%' LIMIT $start, $limit";
            // }

            //Data Total Paket
            $get1 = mysqli_query($con, "SELECT * FROM paket");
            $count1 = mysqli_num_rows($get1);

            //Data paket yang sudah diterima
            $get2 = mysqli_query($con, "SELECT * FROM paket WHERE status='SUDAH'");
            $count2 = mysqli_num_rows($get2);

            //Data paket yang belum diterima
            $get3 = mysqli_query($con, "SELECT * FROM paket WHERE status='BELUM' or status='DiGudang'");
            $count3 = mysqli_num_rows($get3);

            ?>

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-3">
                    <h1 class="h3 mb-0 text-gray-800">History</h1>

                </div>

                <!-- Content Row -->
                <div class="row">

                    <!-- Earnings (Monthly) Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <a href="index.php?page=PaketMasuk" class="btn ">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-0">
                                                Total Paket
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $count1 ?>
                                                        </div>
                                                    </div>
                                                    <div class="col">

                                                    </div>
                                                </div>
                                            </div>
                                        </a>


                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- Earnings (Monthly) Card Example -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <a href="index.php?page=PaketDiterima" class="btn ">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Paket Diterima</div>

                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $count2 ?>
                                                    </div>
                                                </div>
                                                <div class="col">

                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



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
                                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- Content Row -->

                <div class="row">
                    <!-- Topbar Search -->

                    <div class="col-xl-3 col-md-6 mb-4">
                        <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" method="post" action="index.php?page=History">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search for..." name="searchHistory">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search fa-sm"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- DataTales Example -->
                    <?php
                    $search = isset($_POST['searchHistory']) ? $_POST['searchHistory'] : '';
                    if ($search) {
                        $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM paket WHERE nama_penerima LIKE '%$search%'");
                        $total = mysqli_fetch_assoc($result)['total'];
                        $pages = ceil($total / $limit);
                        $query = mysqli_query($con, "SELECT * FROM paket WHERE nama_penerima LIKE '%$search%' LIMIT $start, $limit");
                    } else {
                        $query = mysqli_query($con, "SELECT * FROM paket LIMIT $start, $limit");
                    }
                    if (mysqli_num_rows($query) > 0) :
                    ?>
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
                                                <th>Kode Satpam</th>
                                                <th>Waktu Diterima</th>
                                                <th>Waktu Diambil</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <?php
                                        $i = 0;
                                        while ($m = mysqli_fetch_array($query)) {
                                            $i++;
                                        ?>
                                            <tr>
                                                <th><?php echo $i; ?></t>
                                                <th><?php print $m['jenis_paket'] ?></th>
                                                <th><?php print $m['jenis_ekspedisi'] ?></th>
                                                <th><?php print $m['nama_penerima'] ?></th>
                                                <th><?php print $m['kode_satpam'] ?></th>
                                                <th><?php print $m['waktu_terima'] ?></th>
                                                <th><?php print $m['waktu_ambil'] ?></th>
                                                <th>
                                                    <?php if ($m['status'] == 'SUDAH') : ?>
                                                        <button type="button" class="btn btn-success"><?php echo $m['status']; ?></button>
                                                    <?php else : ?>
                                                        <button type="button" class="btn btn-danger"><?php echo $m['status']; ?></button>
                                                    <?php endif; ?>
                                                </th>
                                            </tr>

                                        <?php
                                        }
                                        ?>
                                    </table>
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination">
                                            <!-- Link untuk halaman sebelumnya -->
                                            <?php if ($halaman > 1) : ?>
                                                <li class="page-item"><a class="page-link" href="?page=History&halaman=<?= $halaman - 1 ?>">Previous</a></li>
                                            <?php else : ?>
                                                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                            <?php endif; ?>

                                            <!-- Link untuk halaman -->
                                            <?php for ($i = 1; $i <= $pages; $i++) : ?>
                                                <li class="page-item <?= ($halaman == $i) ? 'active' : '' ?>"><a class="page-link" href="?page=History&halaman=<?= $i; ?>"><?= $i; ?></a></li>
                                            <?php endfor; ?>

                                            <!-- Link untuk halaman berikutnya -->
                                            <?php if ($halaman < $pages) : ?>
                                                <li class="page-item"><a class="page-link" href="?page=History& halaman=<?= $halaman + 1 ?>">Next</a></li>
                                            <?php else : ?>
                                                <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
        </div>

        <!-- Content Row -->


    </div>
    <!-- /.container-fluid -->

    </div>

</body>

</html>