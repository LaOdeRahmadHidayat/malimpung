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
    <header id="header" class=""></header>
    <div class="container d-flex align-items-center justify-content-between">

        <h1 class="logo"><a href="index.html"><?= $ambilNama; ?></a></h1>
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
        <?php
        $no = 1;
        $ambildata = mysqli_query($conn, "select * from tb_pindah where nama = '$ambilNama'");
        while ($row = mysqli_fetch_array($ambildata)) {
            $id_pindah = $row['id_pindah'];
            $keterangan = $row['keterangan'];
            if (mysqli_num_rows($ambildata) > 0) {
        ?>
                <!-- ======= Counts Section ======= -->
                <section id="counts" class="counts">
                    <div class="container" data-aos="fade-up">
                        <div class="row no-gutters">
                            <div class="count-box">
                                <i class="bi bi-journal-richtext"></i>
                                <br><br>
                                <a>
                                    <h3><strong>Surat Pindah Penduduk</strong></h3>
                                    <?php if ($row['keterangan'] == 'Terima') { ?>
                                        <td class="text-danger">Ajuan Surat Anda Sudah Bisa Dicetak <a href="../admin/print_pindah.php? id_pindah=<?= $id_pindah ?>">Cetak</a></td>
                                    <?php } else if ($row['keterangan'] == 'Tolak') { ?>
                                        <td class="text-success">Surat Anda Di Tolak</td>
                                    <?php } else { ?>
                                        <td class="text-success">Surat Anda Belum Dikonfirmasi</td>
                                    <?php } ?>

                                </a>
                            </div>
                        </div>
                    </div>
                </section><!-- End Counts Section -->
            <?php } else if (mysqli_num_rows($ambildata) < 0) { ?>

                <section id="counts" class="counts">
                    <div class="container" data-aos="fade-up">
                        <div class="row no-gutters">
                            <div class="count-box">
                                <i class="bi bi-journal-richtext"></i>
                                <br><br>
                                <a>
                                    <h3><strong>Surat Keterangan Usaha</strong></h3>
                                    Anda Belum Mengajukan Surat

                                </a>
                            </div>
                        </div>
                    </div>
                </section><!-- End Counts Section -->

            <?php  } ?>

        <?php } ?>




        <?php include 'view/asset/link.php'; ?>

</body>

</html>