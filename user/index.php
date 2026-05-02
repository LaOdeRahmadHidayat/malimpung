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
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Malimpung - Index</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <?php include 'view/asset/style.php';?>

</head>

<body>

  <?php include 'view/viewIndex/header.php';?>

  <section id="hero">
    <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
      <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
      <div class="carousel-inner" role="listbox">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url(../image/90337.jpg)">
          <div class="carousel-container">
            <div class="container">
            <h2 class="animate__animated animate__fadeInDown">Visi</h2>
              <p class="animate__animated animate__fadeInUp">“Mewujudkan Masyarakat Malimpung Menuju Masyarakat yang Sejahtera, Aman, Adil Berlandaskan Pancasila, UUD 1945, Bhinneka Tunggal Ika dan NKRI yang Diridhoi Allah SWT”.</p>
            </div>
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url(../image/0116dfdf0bf9d275459eb8f943e7fce25b6921da141ed16d449245970ab48e15.0.JPG)">
          <div class="carousel-container">
            <div class="container">
            <h2 class="animate__animated animate__fadeInDown">Misi</h2>
              <p class="animate__animated animate__fadeInUp">1.Meningkatkan sumber daya manusia</p>
              <p class="animate__animated animate__fadeInUp">2.Meningkatkan pendapatan masyarakat melalui sektor pertanian, perkebunan, dan perikanan</p>
              <p class="animate__animated animate__fadeInUp">3.Memberikan pelayanan kepada masyarakat dengan cepat dan tepat</p>
              <p class="animate__animated animate__fadeInUp">4.Mengelola potensi wisata yang ada di desa Malimpung</p>
              <p class="animate__animated animate__fadeInUp">5.Peningkatan infrastruktur perdesaan </p>
              <p class="animate__animated animate__fadeInUp">6.Memberikan operasional untuk pengawai syara</p>
              <p class="animate__animated animate__fadeInUp">7.Meningkatkan potensi pemuda di bidang keagamaan, olaraga dan kesenian.</p>
            </div>
          </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url(../image/struktur.jpg)">
          <div class="carousel-container">
            <div class="container">
            <img src="../image/struktur.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
      </a>
      <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
      </a>
    </div>
  </section><!-- End Hero -->
  
  <?php include 'view/viewIndex/mainWidget.php';?>

  <?php include 'view/viewIndex/footer.php';?>

  <?php include 'view/asset/link.php';?>

</body>

</html>