<body id="page-top">
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <nav class="topbar mb-0 ">
            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-3">
                    <h1 class="h3 mb-0 text-gray-800">Tambah Penerima</h1>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="index.php?page=insertDataPenerima">
                                    
                                    <!-- untuk penerima -->
                                    <label for="nama_penerima">Nama Penerima</label>
                                    <input type="text" name="nama_penerima" class="form-control mb-3" value="" required placeholder="Nama Penerima">

                                    <!-- untuk nomor hp -->
                                    <label for="no_hp">No Hp Penerima</label>
                                    <input type="text" name="no_hp" class="form-control mb-3" value="" required placeholder="Nomor Hp Penerima">

                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                    <button type="button" class="btn btn-danger" onclick="window.location.href='index.php?page=Dashboard'">Batal</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Content Row -->
            </div>
            <!-- /.container-fluid -->
        </div>
        <!-- End of Main Content -->
</body>