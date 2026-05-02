<?php
include '../koneksi.php';
// tambah data surat usaha
if(isset($_POST['tambah_usaha'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jkl= $_POST['jkl'];
    $alamat = $_POST['alamat'];
    $jenis_usaha = $_POST['jenis_usaha'];
    $nama_usaha = $_POST['nama_usaha'];
    $keterangan = $_POST['keterangan'];

    // Mendapatkan nama berkas PDF yang diupload
    $pdf = $_FILES['pdf']['name'];

    $sql = mysqli_query($conn,"INSERT INTO tb_usaha (nik, nama, jkl, alamat, jenis_usaha, nama_usaha, pdf, keterangan) VALUES ('$nik','$nama','$jkl','$alamat','$jenis_usaha','$nama_usaha','$pdf','$keterangan')" );


        if ($sql) {
         
            // Menyimpan berkas PDF ke direktori upload
            $targetDirectory = '../berkas/';
            $targetFilePath = $targetDirectory . $pdf;
            move_uploaded_file($_FILES['pdf']['tmp_name'], $targetFilePath);

            
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire(
                        'BERHASIL'
                    )
                    
                </script>
            ";
            header('location:informasi.php');
    }else{
        echo"
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire(
                  'BERHASIL'
                )
            </script>
        ";
        header('location:informasi.php');
    }
}

// tambah data surat skck
if(isset($_POST['tambah_skck'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jkl= $_POST['jkl'];
    $agama = $_POST['agama'];
    $alamat= $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];

    // Mendapatkan nama berkas PDF yang diupload
    $pdf = $_FILES['pdf']['name'];

    $sql = mysqli_query($conn,"INSERT INTO tb_skck (nik, nama, jkl, agama, alamat, pekerjaan, pdf) VALUES ('$nik','$nama','$jkl','$agama','$alamat','$pekerjaan','$pdf')" );


        if ($sql) {
         
            // Menyimpan berkas PDF ke direktori upload
            $targetDirectory = '../berkas/';
            $targetFilePath = $targetDirectory . $pdf;
            move_uploaded_file($_FILES['pdf']['tmp_name'], $targetFilePath);

            
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire(
                        'BERHASIL'
                    )
                    
                </script>
            ";
            header('location:informasi.php');
    }else{
        echo"
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire(
                  'BERHASIL'
                )
            </script>
        ";
        header('location:informasi.php');
    }
}

// tambah data surat pindah
if(isset($_POST['tambah_pindah'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $alamat= $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];
    $telepon = $_POST['telepon'];
    $desa = $_POST['desa'];
    $kec= $_POST['kec'];
    $kab = $_POST['kab'];
    $prov = $_POST['prov'];
    $alasan= $_POST['alasan'];

    // Mendapatkan nama berkas PDF yang diupload
    $pdf = $_FILES['pdf']['name'];

    $sql = mysqli_query($conn,"INSERT INTO tb_pindah (nik, nama, alamat, pekerjaan, telepon, desa, kec, kab, prov, alasan, pdf) values('$nik','$nama','$alamat','$pekerjaan','$telepon','$desa','$kec','$kab','$prov','$alasan','$pdf')" );


        if ($sql) {
         
            // Menyimpan berkas PDF ke direktori upload
            $targetDirectory = '../berkas/';
            $targetFilePath = $targetDirectory . $pdf;
            move_uploaded_file($_FILES['pdf']['tmp_name'], $targetFilePath);

            
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire(
                        'BERHASIL'
                    )
                    
                </script>
            ";
            header('location:informasi.php');
    }else{
        echo"
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire(
                  'BERHASIL'
                )
            </script>
        ";
        header('location:informasi.php');
    }
}


// tambah data akta
if(isset($_POST['tambah_akta'])){
    $nama = $_POST['nama'];
    $tempat= $_POST['tempat'];
    $tanggal = $_POST['tanggal'];
    $jkl = $_POST['jkl'];
    $agama = $_POST['agama'];
    $anak= $_POST['anak'];
    $ayah = $_POST['ayah'];
    $ibu = $_POST['ibu'];

    // Mendapatkan nama berkas PDF yang diupload
    $pdf = $_FILES['pdf']['name'];

    $sql = mysqli_query($conn,"INSERT INTO tb_akta (nama, tempat, tanggal, jkl, agama, anak, ayah, ibu, pdf) VALUES ('$nama','$tempat','$tanggal','$jkl','$agama','$anak','$ayah','$ibu','$pdf')" );


        if ($sql) {
         
            // Menyimpan berkas PDF ke direktori upload
            $targetDirectory = '../berkas/';
            $targetFilePath = $targetDirectory . $pdf;
            move_uploaded_file($_FILES['pdf']['tmp_name'], $targetFilePath);

            
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire(
                        'BERHASIL'
                    )
                    
                </script>
            ";
            header('location:informasi.php');
    }else{
        echo"
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire(
                  'BERHASIL'
                )
            </script>
        ";
        header('location:informasi.php');
    }
}
// if(isset($_POST['tambah_akta'])){
//     $nama = $_POST['nama'];
//     $tempat= $_POST['tempat'];
//     $tanggal = $_POST['tanggal'];
//     $jkl = $_POST['jkl'];
//     $agama = $_POST['agama'];
//     $anak= $_POST['anak'];
//     $ayah = $_POST['ayah'];
//     $ibu = $_POST['ibu'];

//     $add = mysqli_query($conn,"insert into tb_akta(nama, tempat, tanggal, jkl, agama, anak, ayah, ibu) values('$nama','$tempat','$tanggal','$jkl','$agama','$anak','$ayah','$ibu')" );
//     if($add){
//         echo('benar');
//         header('location:informasi.php');
//     }else{
//         echo'gagal';
//         header('location:akta.php');
//     }
// }

?>