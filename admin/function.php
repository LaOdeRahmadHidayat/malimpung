<?php
include '../koneksi.php';
// tambah data surat usaha

// update data surat uusaha
if(isset($_POST['konfirmasi'])){
    $id_usaha = $_POST['id_usaha'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jkl = $_POST['jkl'];
    $alamat = $_POST['alamat'];
    $jenis_usaha = $_POST['jenis_usaha'];
    $nama_usaha = $_POST['nama_usaha'];
    $keterangan = $_POST['keterangan'];


    $update = mysqli_query($conn,"update tb_usaha set nik='$nik', nama='$nama', jkl='$jkl', alamat='$alamat', jenis_usaha='$jenis_usaha', nama_usaha='$nama_usaha', keterangan='$keterangan' where id_usaha='$id_usaha'");
    if($update){
        header('location:usaha.php');
    }else{
        echo'gagal';
        header('location:usaha.php');
    }
}
if(isset($_POST['delete_usaha'])){
    $id_usaha = $_POST['id_usaha'];

    $hapus = mysqli_query($conn, "delete from tb_usaha where id_usaha='$id_usaha'");
    if($hapus){
        header('location:usaha.php');
    }else{
        echo'gagal';
        header('location:usaha.php');
    }
};

// edit skck
if(isset($_POST['edit_skck'])){
    $id_skck = $_POST['id_skck'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jkl = $_POST['jkl'];
    $agama= $_POST['agama'];
    $alamat = $_POST['alamat'];
    $pekerjaan = $_POST['pekerjaan'];
    $keterangan = $_POST['keterangan'];


    $update = mysqli_query($conn,"update tb_skck set nik='$nik', nama='$nama', jkl='$jkl', agama='$agama', alamat='$alamat', pekerjaan='$pekerjaan', keterangan='$keterangan' where id_skck='$id_skck'");
    if($update){
        header('location:skck.php');
    }else{
        echo'gagal';
        header('location:skck.php');
    }
}

if(isset($_POST['delete_skck'])){
    $id_skck = $_POST['id_skck'];

    $hapus = mysqli_query($conn, "delete from tb_skck where id_skck='$id_skck'");
    if($hapus){
        header('location:skck.php');
    }else{
        echo'gagal';
        header('location:skck.php');
    }
};

// edit pindah
if(isset($_POST['edit_pindah'])){
    $id_pindah = $_POST['id_pindah'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $pekerjaan= $_POST['pekerjaan'];
    $telepon = $_POST['telepon'];
    $desa = $_POST['desa'];
    $kec= $_POST['kec'];
    $kab = $_POST['kab'];
    $prov = $_POST['prov'];
    $alasan = $_POST['alasan'];
    $keterangan = $_POST['keterangan'];


    $update = mysqli_query($conn,"update tb_pindah set nik='$nik', nama='$nama', alamat='$alamat', pekerjaan='$pekerjaan', telepon='$telepon', desa='$desa', kec='$kec', kab='$kab', prov='$prov', alasan='$alasan',keterangan='$keterangan' where id_pindah='$id_pindah'");
    if($update){
        header('location:pindah.php');
    }else{
        echo'gagal';
        header('location:pindah.php');
    }
}

if(isset($_POST['delete_pindah'])){
    $id_pindah = $_POST['id_pindah'];

    $hapus = mysqli_query($conn, "delete from tb_pindah where id_pindah='$id_pindah'");
    if($hapus){
        header('location:pindah.php');
    }else{
        echo'gagal';
        header('location:pindah.php');
    }
};

// edit akta
if(isset($_POST['edit_akta'])){
    $id_akta = $_POST['id_akta'];
    $nama = $_POST['nama'];
    $tempat = $_POST['tempat'];
    $tanggal = $_POST['tanggal'];
    $jkl = $_POST['jkl'];
    $agama = $_POST['agama'];
    $anak = $_POST['anak'];
    $ayah = $_POST['ayah'];
    $ibu = $_POST['ibu'];
    $keterangan = $_POST['keterangan'];


    $update = mysqli_query($conn,"update tb_akta set nama='$nama', tempat='$tempat', tanggal='$tanggal', jkl='$jkl', agama='$agama', anak='$anak', ayah='$ayah', ibu='$ibu',keterangan='$keterangan' where id_akta='$id_akta'");
    if($update){
        header('location:akta.php');
    }else{
        echo'gagal';
        header('location:akta.php');
    }
}

if(isset($_POST['delete_akta'])){
    $id_akta = $_POST['id_akta'];

    $hapus = mysqli_query($conn, "delete from tb_akta where id_akta='$id_akta'");
    if($hapus){
        header('location:akta.php');
    }else{
        echo'gagal';
        header('location:akta.php');
    }
};
?>