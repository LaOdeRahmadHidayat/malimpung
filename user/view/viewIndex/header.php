<!-- ======= Header ======= -->
<?php 
  include '../koneksi.php';
  session_start();
?>
<header id="header" class="fixed-top">
    <div class="container d-flex align-items-center justify-content-between">

        <h1 class="logo"><a href="index.php"><?= $ambilNama;?></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

        <nav id="navbar" class="navbar">
        
            <ul>
                <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
                <li><a class="nav-link scrollto" href="#counts">Ajukan Surat</a></li>
                <li><a class="nav-link scrollto" href="informasi.php">Surat Yang Diajukan</a></li>
                <li><a href="../index.php" class="nav-link scrollto">Logout</a></li> 
            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->

    </div>
</header><!-- End Header -->