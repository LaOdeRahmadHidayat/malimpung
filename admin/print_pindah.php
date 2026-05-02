<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="img/logopinrang.png">
    <title>Kelurahan Malimpung</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/css/bootstrap.min.css" integrity="sha384-rwoIResjU2yc3z8GV/NPeZWAv56rSmLldC3R/AZzGRnGxQQKnKkoFVhFQhNUwEyJ" crossorigin="anonymous">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <!-- Begin tracking codes here, including ShareThis/Analytics -->

    <!-- End tracking codes here, including ShareThis/Analytics -->
</head>

<body class="layout-default">
    <!-- Begin Menu Navigation
================================================== -->
    <!-- End Menu Navigation
================================================== -->

    <!-- Home Jumbotron
    ================================================== -->
    <?php
    include "../koneksi.php";
    $sql = mysqli_query($conn, "select * from tb_pindah where id_pindah='$_GET[id_pindah]'");
    $data = mysqli_fetch_array($sql);
    ?>
    <br><br><br><br>
    <center>
        <table border="0">
            <tr>
                <td><img src="../image/logo.png" width="90" height="90"></td>
                <td>
                    <center>
                        <h4>PEMERINTAH KABUPATEN PINRANG</h4>
                        <h4>KECAMATAN PATAMPANUA</h4>
                        <h4>KELUARAHAN MALIMPUNG</h4>
                    </center>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <hr>
                </td>
            </tr>
        </table>
        <div>
            <center><b>SURAT KETERANGAN PINDAH PENDUDUK</b></center>
            <center id="nomorSurat">nomor: .................</center>
            <script>
                var tanggalSaatIni = new Date();

                // Mengambil komponen-komponen tanggal dari objek tanggal
                var tahun = tanggalSaatIni.getFullYear();
                var bulan = tanggalSaatIni.getMonth() + 1; // Ingat: Januari dimulai dari indeks 0
                var tanggal = tanggalSaatIni.getDate();

                // Format bulan dan tanggal agar memiliki dua digit jika hanya satu digit
                if (bulan < 10) {
                    bulan = '0' + bulan;
                }
                if (tanggal < 10) {
                    tanggal = '0' + tanggal;
                }

                // Mendapatkan elemen di mana nomor surat akan ditampilkan
                var nomorSuratElem = document.getElementById('nomorSurat');

                // Fungsi untuk menghasilkan nomor otomatis
                function generateNomorOtomatis() {
                    var nomor = Math.floor(Math.random() * 10); // Menggunakan angka acak untuk sementara
                    return nomor;
                }

                // Memperbarui nomor surat dengan nomor otomatis yang dihasilkan
                function updateNomorSurat() {
                    var nomorOtomatis = generateNomorOtomatis();
                    nomorSuratElem.textContent = 'nomor: ' + nomorOtomatis +' / '+ tanggal + ' / ' + bulan + ' / ' + tahun;
                }

                // Memanggil fungsi pertama kali untuk mengisi nomor surat awal
                updateNomorSurat();
            </script>
        </div>
        <br>
        <table>
            <tr>
                <td>Yang bertanda tangan dibawah ini Lurah Malimpung menerangkan bahwa :</td>
            </tr>
        </table>
        <table>
            <tr>
                <td style="width: 30%;">NIK</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['nik']; ?></td>

            </tr>
            <tr>
                <td style="width: 30%;">NAMA</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['nama']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">ALAMAT</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['alamat']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">PEKERJAAN</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['pekerjaan']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">TELEPON</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['telepon']; ?></td>
            </tr>
            <tr>
                <td>PINDAH DI - </td>
            </tr>
            <tr>
                <td style="width: 30%;">KELURAHAN/DESA</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['desa']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">KECAMATAN</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['kec']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">KABUPATEN/KOTA</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['kab']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">PROVINSI</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['prov']; ?></td>
            </tr>
            <tr>
                <td style="width: 30%;">ALASAN PINDAH</td>
                <td style="width: 5%;">:</td>
                <td><?php echo $data['alasan']; ?></td>
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <td>Demikian surat ini kami buat dengan sebenar-benarnya dan untuk dipergunakan sebagai mana mestinya.</td>
            </tr>
        </table>
        <table width="625">
            <tr>
                <td width="430x"></td>
                <td class="text" id="tanggalSekarang">
                    <script>
                        var tanggalSaatIni = new Date();

                        // Mengambil komponen-komponen tanggal dari objek tanggal
                        var tahun = tanggalSaatIni.getFullYear();
                        var bulan = tanggalSaatIni.getMonth() + 1; // Ingat: Januari dimulai dari indeks 0
                        var tanggal = tanggalSaatIni.getDate();

                        // Format bulan dan tanggal agar memiliki dua digit jika hanya satu digit
                        if (bulan < 10) {
                            bulan = '0' + bulan;
                        }
                        if (tanggal < 10) {
                            tanggal = '0' + tanggal;
                        }

                        // Menggabungkan komponen-komponen tanggal menjadi string dalam format "YYYY-MM-DD"
                        var tanggalFormat = 'Pinrang, ' + tahun + '-' + bulan + '-' + tanggal;

                        // Menampilkan tanggal dalam elemen dengan id "tanggalSekarang"
                        document.getElementById('tanggalSekarang').textContent = tanggalFormat;
                    </script>
                    <br>Mengetahui, Lurah Malimpung <br>
                    <img src="../image/tandatangan.jpg" alt="" height="100px">
                    <br>SARIPUDDIN TALLE, SE
                </td>
            </tr>
        </table>
    </center>
    <script>
        window.print();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.0/js/tether.min.js" integrity="sha384-DztdAPBWPRXSA/3eYEEUWrWCy7G5KFbe8fFjk5JAIxUYHKkDx6Qin1DkWx51bBrb" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js" integrity="sha384-vBWWzlZJ8ea9aCX4pEW3rVHjgjt7zpkNpZk+02D9phzyeVkE+jo0ieGizqPLForn" crossorigin="anonymous"></script>
    <script src="assets/js/ie10-viewport-bug-workaround.js"></script>
    <script src="assets/js/masonry.pkgd.min.js"></script>
    <script src="assets/js/theme.js"></script>
</body>

</html>