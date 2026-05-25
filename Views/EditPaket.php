<?php
$paketModel = new Paket_model();
$id_paket = isset($_GET['id_paket']) ? $_GET['id_paket'] : '';
$data = $paketModel->getAllDataByID($id_paket);

if (!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href = 'index.php?page=paketmasuk';
          </script>";
    exit;
}
?>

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
                    <h1 class="h3 mb-0 text-gray-800">Edit Paket</h1>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="index.php?page=updateDataPaket">
                                    <!-- Hidden input for id_paket -->
                                    <input type="hidden" name="id_paket" value="<?php echo $id_paket; ?>">

                                    <!-- Status -->
                                    <label for="status">Status</label>
                                    <select name="status" class="form-select form-control mb-3" aria-label="Default select example" required>
                                        <?php $status = $data['status'] ?>
                                        <option value="BELUM" <?= $status == 'BELUM' ? 'selected' : '' ?>>BELUM</option>
                                        <option value="SUDAH" <?= $status == 'SUDAH' ? 'selected' : '' ?>>SUDAH</option>
                                        <option value="DiGudang" <?= $status == 'DiGudang' ? 'selected' : '' ?>>Di Gudang</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-primary">Update</button>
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
