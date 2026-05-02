<!DOCTYPE html>
<html lang="en">
<?php
    session_start();
    if(!isset($_SESSION['username'])){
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

  <?php include 'view/asset/style.php';?>

</head>

<body>
  <!-- ======= Header ======= -->
<header id="header" class=""></header>
    <div class="container d-flex align-items-center justify-content-between">

        <h1 class="logo"><a href="index.html"><?= $ambilNama;?></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

        <nav id="navbar" class="navbar">
            <ul>
                <li><a class="nav-link scrollto active" href="index.php">Home</a></li>
                <li><a class="nav-link scrollto" href="index.php">Ajukan Surat</a></li>
                <li><a class="nav-link scrollto" href="informasi.php">Surat Yang Diajukan</a></li>

            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->

    </div>
</header><!-- End Header -->

<main id="main">
    <br>
    <!-- ======= Counts Section ======= -->
    <section id="counts" class="counts">
        <div class="container" data-aos="fade-up">
            <div class="row no-gutters">
                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <br><br>
                        <a><h3><strong>Surat Keterangan Usaha</strong></h3></a>
                        <a href="infousaha.php">Informasi Surat</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <br><br>
                        <a><h3><strong>Rekomendasi SKCK</strong></h3></a>
                        <a href="infoskck.php">Informasi Surat</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <br><br>
                        <a><h3><strong>Surat Pindah Penduduk</strong></h3></a>
                        <a href="infopindah.php">Informasi Surat</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-md-flex align-items-md-stretch">
                    <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <br><br>
                        <a><h3><strong>Surat Akta Kelahiran</strong></h3></a>
                        <a href="infoakta.php">Informasi Surat</a>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Counts Section -->


  <?php include 'view/asset/link.php';?>

</body>

</html>