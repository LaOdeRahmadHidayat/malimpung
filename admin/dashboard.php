<!DOCTYPE html>
<html lang="en">
<?php
session_start();
if (!isset($_SESSION['username'])) {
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

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include 'view/sidebar/sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <?php include 'view/topbar/topbar.php'; ?>
                <!-- <h1 class="text-center">SELAMAT DATANG</h1> -->
                <!-- <img src="../image/90337.jpg" alt=""> -->
                
                <div style="background-image: url(../image/90337.jpg)">
                <div class="container">
            <h2 class="animate__animated animate__fadeInDown">Visi</h2>
              <p class="animate__animated animate__fadeInUp">“Mewujudkan Masyarakat Malimpung Menuju Masyarakat yang Sejahtera, Aman, Adil Berlandaskan Pancasila, UUD 1945, Bhinneka Tunggal Ika dan NKRI yang Diridhoi Allah SWT”.</p>
            </div>
                </div>
                <div style="background-image: url(../image/90337.jpg)">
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
            <img src="../image/struktur.jpg" alt="">

        </div>
        <!-- End of Main Content -->


    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'view/logout.php'; ?>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>