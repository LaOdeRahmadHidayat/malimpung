<!DOCTYPE html>
<html lang="en">
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include '../koneksi.php';

$ambilId = $_SESSION['id_user'];
$ambilNama = $_SESSION['nama'];
?>

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kelurahan Malimpung</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <?php include 'view/asset/style.php'; ?>

</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="">
        <div class="container d-flex align-items-center justify-content-between">

            <h1 class="logo"><a href="index.html"><?= $ambilNama; ?></a></h1>
            <!-- Uncomment below if you prefer to use an image logo -->
            <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
                    <li><a class="nav-link scrollto" href="index.php">Ajukan Surat</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <main id="main">
        <br>
        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact section-bg">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Format</h2>
                    <p>Pengajuan Surat Keterangan Pindah Penduduk</p>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <form action="function.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="nik" id="subject" placeholder="NIK" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="nama" id="subject" placeholder="Nama" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="alamat" id="subject" placeholder="Alamat" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="pekerjaan" id="subject" placeholder="Pekerjaan" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="telepon" id="subject" placeholder="Telepon" required>
                                </div>
                                <div class="form-group mt-3">
                                    <h4>PINDAH DI</h4>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="desa" id="subject" placeholder="Keluraha/Desa" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="kec" id="subject" placeholder="Kecamatan" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="kab" id="subject" placeholder="Kab/Kota" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="prov" id="subject" placeholder="Provinsi" required>
                                </div>
                                <div class="form-group mt-3">
                                    <label for=""><a href="">Alasan Pindah</a></label>
                                    <textarea name="alasan" id="" class="form-control"></textarea>
                                </div>
                                <div class="form-group mt-3">
                                        <label for="pdf">File PDF:</label>
                                        <input type="file" id="pdf" name="pdf" accept=".pdf" class="form-control-file" required>
                                    </div>
                                <div class="my-3">

                                </div>
                                <br>
                                <button type="submit" style="background-color: #4CAF50; /* Green */border: none; color: white;padding: 15px 32px;text-align: center;text-decoration: none;display: inline-block;font-size: 16px;" name="tambah_pindah">Ajukan</button>
                        </form>
                    </div>
                </div>
            </div>
        </section><!-- End Contact Section -->
    </main><!-- End #main -->

    <?php include 'view/asset/link.php'; ?>

</body>

</html>