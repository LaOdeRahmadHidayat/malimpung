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
                    <h1 class="h3 mb-2 text-gray-800">Data pegawai</h1>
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
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                                        Tambah
                                    </button>
                                    <a href="#" class="btn btn-success" onclick="printTable()"> <i class="fas fa-print mr-2"></i>Print</a>
                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Form Tambah Data pegawai</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Nama Pegawai</label>
                                                            <input type="text" class="form-control" name="nama">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Jenis Kelamin</label>
                                                            <select name="akses" class="form-control text-center" id="validationCustom04">
                                                                <option selected>- - Pilih Jenis Kelamin - -</option>
                                                                <option value="Pria">Pria</option>
                                                                <option value="Wanita">Wanita</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Username</label>
                                                            <input type="text" class="form-control" name="jenis">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Password</label>
                                                            <input type="text" class="form-control" name="tgl">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Jabatan</label>
                                                            <select name="akses" class="form-control text-center" id="validationCustom04">
                                                                <option selected>- - silahakan Pilih Jabatan - -</option>
                                                                <option value="admin">Admin/Bendahara</option>
                                                                <option value="user">Staff</option>
                                                                <option value="maneger">Maneger</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Gambar</label>
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" onchange="showFileNameAndImage(this)" name="foto" id="inputGroupFile04" aria-describedby="inputGroupFileAddon04">
                                                                <label class="custom-file-label" for="inputGroupFile04"></label>
                                                                <div id="imagePreview"></div>
                                                                <script>
                                                                    function showFileNameAndImage(input) {
                                                                        var fileName = input.files[0].name;
                                                                        var fileNameLabel = document.querySelector('label[for="inputGroupFile04"]');
                                                                        fileNameLabel.textContent = fileName;

                                                                        var reader = new FileReader();
                                                                        reader.onload = function(e) {
                                                                            var previewElement = document.getElementById("imagePreview");
                                                                            previewElement.innerHTML = '';

                                                                            var imgElement = document.createElement("img");
                                                                            imgElement.src = e.target.result;
                                                                            imgElement.style.maxWidth = "90px";
                                                                            imgElement.style.maxHeight = "90px";
                                                                            previewElement.appendChild(imgElement);
                                                                        };

                                                                        reader.readAsDataURL(input.files[0]);
                                                                    }
                                                                </script>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary" name="tambah_data">Save changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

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
                                            <th>Name</th>
                                            <th>JK</th>
                                            <th>Hak Akses</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <th>NIK</th>
                                            <th>Photo</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <tr>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle "></td>
                                                <td class="align-middle text-center"><img src="img/data_img/" alt="" width="200px"></td>
                                                <td class="align-middle">
                                                    <div class="text-center">
                                                        <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hps<?= $id_pegawai; ?>">Hapus</a>
                                                        <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit<?= $id_pegawai; ?>"> <i class="fas fa-edit mr-2"></i>Edit</a>
                                                    </div>
                                                    <!-- Modal Edit -->
                                                    <div class="modal fade" id="edit<?= $id_pegawai; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Edit pegawai</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <form action="" method="POST" enctype="multipart/form-data">
                                                                    <input type="hidden" class="form-control mb-3" value="" name="id_pegawai" readonly>
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Nama Pegawai</label>
                                                                            <input type="text" class="form-control" name="nama" value="">
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Jenis Kelamin</label>
                                                                            <input type="number" class="form-control" name="stok" value="">
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-2">
                                                                                <div class="mb-3">
                                                                                    <p>Foto Saat Ini</p>
                                                                                    <img src="img/data_img/" alt="" width="100px">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-2">
                                                                                <div class="mb-3">
                                                                                    <p>Gambar Baru</p>
                                                                                    <img id="currentImage" width="100px">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-8">
                                                                                <div class="mb-3">
                                                                                    <label>Masukan Gambar Baru</label>
                                                                                    <div class="custom-file">
                                                                                        <input type="file" class="custom-file-input" onchange="tampil(this)" name="foto" id="fileName" aria-describedby="inputGroupFileAddon04">
                                                                                        <label class="custom-file-label" for="fileName">Pilih file</label>
                                                                                        <script>
                                                                                            function tampil(input) {
                                                                                                var fileName = input.files[0].name;
                                                                                                var fileNameLabel = document.querySelector('label[for="fileName"]');
                                                                                                fileNameLabel.textContent = fileName;

                                                                                                var reader = new FileReader();
                                                                                                reader.onload = function(e) {
                                                                                                    var currentImage = document.getElementById("currentImage");
                                                                                                    currentImage.src = e.target.result;
                                                                                                    currentImage.style.maxWidth = "200px"; // Atur lebar maksimum gambar
                                                                                                    currentImage.style.maxHeight = "200px"; // Atur tinggi maksimum gambar
                                                                                                };

                                                                                                reader.readAsDataURL(input.files[0]);
                                                                                            }
                                                                                        </script>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary" name="edit_data">Save changes</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- End Modal Edit -->
                                                    <div class="modal fade" id="hps<?= $id_pegawai; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Hapus pegawai</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <form action="" method="POST" enctype="multipart/form-data">
                                                                    <input type="hidden" class="form-control mb-3" value="<?= $id_pegawai; ?>" name="id_pegawai" readonly>
                                                                    <div class="modal-body">
                                                                        <div class="row align-items-center">
                                                                            <div class="col-4 justify-content-center">
                                                                                <img src="img/boneka/<?= $img; ?>" alt="" width="200px" height="auto">
                                                                                <h3 class="text-dark"><?= $nama; ?></h3>
                                                                            </div>
                                                                            <div class="col-8">
                                                                                <h2 class="text-dark"><b>Apakah Anda Yakin ingin mengapus Data Kue <?= $nama; ?> tersebut ?</b></h2>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary" name="delete_brg">Delete</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                    </tbody>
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