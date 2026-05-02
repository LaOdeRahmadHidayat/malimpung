<!DOCTYPE html>
<html lang="en">
<?php
session_start();
    if(!isset($_SESSION['username'])){
        header('Location: login.php');
        exit;
    }
    include '../koneksi.php';

    $ambilId = $_SESSION['id_admin'];
    $ambilNama = $_SESSION['username'];
?>
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - Dashboard</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php
        $page = 1;
        include 'view/sidebar/sidebar.php';
        ?>
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include 'view/topbar/topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Data Surat Pindah Penduduk</h1>
                    </p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <?php if (isset($_GET['success'])) { ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong><?= $_GET['success']; ?></strong>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php } ?>
                            <div class="row">
                                <div class="col-8">
                                    <!-- Button trigger modal -->
                                    <a href="#" class="btn btn-success" onclick="printTable()"> <i class="fas fa-print mr-2"></i>Print</a>

                                </div>

                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <label for="dateFilter">Filter by Date:</label>
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIK</th>
                                            <th>Nama</th>
                                            <th>Alamat</th>
                                            <th>Pekerjaan</th>
                                            <th>Telepon</th>
                                            <th>Keluraha/Desa</th>
                                            <th>Kecamatan</th>
                                            <th>Kab/Kota</th>
                                            <th>Provinsi</th>
                                            <th>Alasan Pindah</th>
                                            <th>PDF</th>
                                            <th>Keterangan</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $no = 1;
                                        // query select data
                                        $ambildata = mysqli_query($conn, "select * from tb_pindah");
                                        // looping lalu pecahkan menjadi array
                                        while ($data = mysqli_fetch_array($ambildata)) {
                                            $id_pindah = $data['id_pindah'];
                                            $nik= $data['nik'];
                                            $nama = $data['nama'];
                                            $alamat = $data['alamat'];
                                            $pekerjaan = $data['pekerjaan'];
                                            $telepon = $data['telepon'];
                                            $desa = $data['desa'];
                                            $kec = $data['kec'];
                                            $kab = $data['kab'];
                                            $prov = $data['prov'];
                                            $alasan = $data['alasan'];
                                            $pdf = $data['pdf'];
                                            $keterangan = $data['keterangan'];
                                        ?>
                                        <tr>
                                            <td class="align-middle "><?= $no++; ?></td>
                                            <td class="align-middle "><?= $nik; ?></td>
                                            <td class="align-middle "><?= $nama; ?></td>
                                            <td class="align-middle "><?= $alamat; ?></td>
                                            <td class="align-middle "><?= $pekerjaan; ?></td>
                                            <td class="align-middle "><?= $telepon; ?></td>
                                            <td class="align-middle "><?= $desa; ?></td>
                                            <td class="align-middle "><?= $kec; ?></td>
                                            <td class="align-middle "><?= $kab; ?></td>
                                            <td class="align-middle "><?= $prov; ?></td>
                                            <td class="align-middle "><?= $alasan; ?></td>
                                            <td class="align-middle "><a href="../berkas/<?= $pdf ?>." target="_blank"><?= $pdf ?></td> 
                                            <td class="align-middle "><?= $keterangan; ?></td>
                                            <td class="align-middle">
                                                <div class="text-center">
                                                    <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hps<?= $id_pindah; ?>">Hapus</a>
                                                    <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit<?= $id_pindah; ?>"> <i class="fas fa-edit mr-2"></i>Konfirmasi</a>
                                                    <a href="print_pindah.php? id_pindah=<?= $id_pindah ?>" class="btn btn-success btn-sm" onclick="printTable()"> <i class="fas fa-print mr-2"></i>Print</a>
                                                </div>
                                                <!-- Modal Edit -->
                                                <div class="modal fade" id="edit<?= $id_pindah; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Surat</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="function.php" method="POST" enctype="multipart/form-data">
                                                                <input type="hidden" class="form-control mb-3" value="<?= $id_pindah; ?>" name="id_pindah" readonly>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">NIK</label>
                                                                        <input type="text" class="form-control" name="nik" value="<?= $nik; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Nama</label>
                                                                        <input type="text" class="form-control" name="nama" value="<?= $nama; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Alamat</label>
                                                                        <input type="text" class="form-control" name="alamat" value="<?= $alamat; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Pekerjaan</label>
                                                                        <input type="text" class="form-control" name="pekerjaan" value="<?= $pekerjaan; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Telepon</label>
                                                                        <input type="text" class="form-control" name="telepon" value="<?= $telepon; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Kelurahan/Desa</label>
                                                                        <input type="text" class="form-control" name="desa" value="<?= $desa; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Kecamatan</label>
                                                                        <input type="text" class="form-control" name="kec" value="<?= $kec; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Kab/Kota</label>
                                                                        <input type="text" class="form-control" name="kab" value="<?= $kab; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Provinsi</label>
                                                                        <input type="text" class="form-control" name="prov" value="<?= $prov; ?>">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Alasan</label>
                                                                        <textarea name="alasan" id="" cols="50" rows="2" class="form-control"><?= $alasan; ?></textarea>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Konfirmasi</label><br>
                                                                        <input type="radio" name="keterangan" id="terima" value="Terima">
                                                                        <label for="terima">Terima</label>
                                                                        <input type="radio" name="keterangan" id="tolak" value="Tolak">
                                                                        <label for="tolak">Tolak</label>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-primary" name="edit_pindah">Konfirmasi</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End Modal Edit -->
                                                <div class="modal fade" id="hps<?= $id_pindah; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Hapus Ajuan</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="function.php" method="POST" enctype="multipart/form-data">
                                                                <input type="hidden" class="form-control mb-3" value="<?= $id_pindah; ?>" name="id_pindah" readonly>
                                                                <div class="modal-body">
                                                                    <div class="row align-items-center">
                                                                        <div class="col-8">
                                                                            <h2 class="text-dark"><b>Apakah Anda Yakin ingin mengapus Data Ajuan <?= $nama; ?> tersebut ?</b></h2>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-primary" name="delete_pindah">Delete</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->


        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <?php include 'view/logout.php'; ?>
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

    <?php if (isset($_GET['error'])) { ?>
        <!-- Sweet alert -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Gambar Harus Berekstensi JPG / PNG'
            })
        </script>
    <?php } ?>

</body>

</html>