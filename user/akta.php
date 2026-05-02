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

            <h1 class="logo"><a href="index.php"><?= $ambilNama; ?></a></h1>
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
                    <p>Pengajuan Surat Rekomendasi Akta Kelahiran</p>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <form action="function.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="nama" id="subject" placeholder="Nama" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="tempat" id="subject" placeholder="Tempat Lahir" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="date" class="form-control" name="tanggal" id="subject" placeholder="Tanggal Lahir" required>
                                </div>
                                <div class="form-group mt-3">
                                    <select name="jkl" id="" class="form-control" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki"> Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="agama" id="subject" placeholder="Agama" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="number" class="form-control" name="anak" id="subject" placeholder="Anak Ke-" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="ayah" id="subject" placeholder="Nama Ayah" required>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="ibu" id="subject" placeholder="Nama Ibu" required>
                                </div>
                                <div class="form-group mt-3">
                                        <label for="pdf">File PDF:</label>
                                        <input type="file" id="pdf" name="pdf" accept=".pdf" class="form-control-file" required>
                                    </div>
                                <div class="my-3">

                                </div>
                                <br>
                                <button type="submit" style="background-color: #4CAF50; /* Green */border: none; color: white;padding: 15px 32px;text-align: center;text-decoration: none;display: inline-block;font-size: 16px;" name="tambah_akta">Ajukan</button>
                        </form>
                    </div>
                </div>
            </div>
        </section><!-- End Contact Section -->
    </main><!-- End #main -->

    <?php include 'view/asset/link.php'; ?>

</body>

</html>