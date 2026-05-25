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
                    <h1 class="h3 mb-0 text-gray-800">Tambah Paket</h1>
                </div>

                <!-- Content Row -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="index.php?page=insertDataPaket">

                                    <!-- jenis paket -->
                                    <label for="jenis_paket">Jenis Paket</label>
                                    <select name="jenis_paket" class="form-select form-control mb-3" aria-label="Default select example" required>
                                        <option value="Surat">Surat</option>
                                        <option value="Berkas">Berkas</option>
                                        <option value="Paket">Paket</option>
                                    </select>

                                    <!-- jenis Ekspedisi -->
                                    <label for="jenis_ekspedisi">Ekspedisi</label>
                                    <select name="jenis_ekspedisi" class="form-select form-control mb-3" aria-label="Default select example" required>
                                        <option value="POS">POS</option>
                                        <option value="JNE">JNE</option>
                                        <option value="J&T">J&T</option>
                                        <option value="INDAH CARGO">INDAH CARGO</option>
                                        <option value="LION PARCEL">LION PARCEL</option>
                                        <option value="TIKI">TIKI</option>
                                        <option value="SI CEPAT">SI CEPAT</option>
                                        <option value="SHOPEE">SHOPEE</option>
                                        <option value="TOKOPEDIA">TOKOPEDIA</option>
                                        <option value="LAZADA">LAZADA</option>
                                        <option value="BUKALAPAK">BUKALAPAK</option>
                                        <option value="BLIBLI">BLIBLI</option>
                                        <option value="GOJEK">GOJEK</option>
                                        <option value="GRAB">GRAB</option>
                                        <option value="MAXIM">MAXIM</option>
                                        <option value="Lainnya..">Lainnya..</option>
                                    </select>
                                    
                                    <!-- untuk penerima -->
                                    <label for="nama_penerima">Nama Penerima</label>
                                    <select name="nama_penerima" class="form-select form-control mb-3" aria-label="Default select example" required>
                                        <?php 
                                        $conn = mysqli_connect("localhost", "root", "", "projectsurpa");
                                        $sql = "SELECT nama_penerima FROM penerima";
                                        $result = $conn->query($sql);
                                        if($result->num_rows > 0){
                                            while($row = $result->fetch_assoc()){
                                                echo "<option value='" . $row["nama_penerima"] . "'>" . $row["nama_penerima"]."</option>";
                                            }
                                        } else { 
                                            echo "<option value=''>Nama penerima Tidak Ada</option>";
                                        }
                                        ?>
                                    </select>
                                    
                                    <!-- untuk satpam -->
                                    <label for="kode_satpam">Kode Satpam</label>
                                    <select name="kode_satpam" class="form-select form-control mb-3" aria-label="Default select example" required>
                                        <?php
                                        $sql = "SELECT kode_satpam FROM satpam";
                                        $result = $conn->query($sql);
                                        if($result->num_rows > 0){
                                            while($row = $result->fetch_assoc()){
                                                echo "<option value='" . $row["kode_satpam"] . "'>" . $row["kode_satpam"]."</option>";
                                            }
                                        } else { 
                                            echo "<option value=''>Kode Satpam Tidak Ada</option>";
                                        }
                                        ?>
                                        <!-- <option value="AHT">AHT</option>
                                        <option value="MYS">MYS</option>
                                        <option value="HAI">HAI</option> -->
                                    </select>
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