<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/login.css">
  <link rel="icon" href="image/logo.png">
  <title>Kelurahan Malimpung</title>
</head>

<body>
  <div class="wrapper">
    <div class="logo">
      <img src="image/logo.png" alt="">
    </div>
    <form class="p-3 mt-3" method="POST">
      <div class="form-field d-flex align-items-center">
        <span class="far fa-user"></span>
        <input type="text" name="user" id="userName" placeholder="Username">
      </div>
      <div class="form-field d-flex align-items-center">
        <span class="fas fa-key"></span>
        <input type="password" name="pass" id="pwd" placeholder="Password">
      </div>
      <button type="submit" class="btn mt-3" name="login">Login</button>
    </form> 
    <div class="text-center fs-6"><br>
      <center><a href="register.php">Register</a>
      <br>
      <center><a href="login_admin.php">Login Admin</a></center>
    </center>
    </div>
  </div>
  <?php
  session_start();
  require 'koneksi.php';

  if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $cekuser = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$user' AND password='$pass'");
    $hitung = mysqli_num_rows($cekuser);

    if ($hitung > 0) {
      $ambilData = mysqli_fetch_array($cekuser);
      $role = $ambilData['level'];
      $id_pegawai = $ambilData['id_user'];
      $nama = $ambilData['nama'];
      $username = $ambilData['username'];
      if ($role == 'user') {
        $_SESSION['log'] = 'logged';
        $_SESSION['level'] = 'user';
        $_SESSION['id_user'] = $id_user;
        $_SESSION['nama'] = $nama;
        $_SESSION['username'] = $username;
        echo "
              <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js'></script>
              <script>
                Swal.fire({
                  icon: 'success',
                  title: 'Login Berhasil',
                  showConfirmButton: false,
                  timer: 1500
                }).then(function() {
                  window.location.href = 'user/index.php';
                });
              </script>";
        exit();
      } elseif ($role == 'admin') {
        $_SESSION['log'] = 'logged';
        $_SESSION['level'] = 'admin';
        $_SESSION['id'] = $id_pegawai;
        $_SESSION['nama'] = $nama;
        $_SESSION['username'] = $username;
        echo "
              <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js'></script>
              <script>
                Swal.fire({
                  icon: 'success',
                  title: 'Login Berhasil',
                  showConfirmButton: false,
                  timer: 1500
                }).then(function() {
                  window.location.href = 'user/dashboard_user.php';
                });
              </script>";
        exit();
      } elseif ($role == 'maneger') {
        $_SESSION['log'] = 'logged';
        $_SESSION['level'] = 'maneger';
        $_SESSION['id'] = $id_pegawai;
        $_SESSION['nama'] = $nama;
        $_SESSION['username'] = $username;
        echo "
              <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js'></script>
              <script>
                Swal.fire({
                  icon: 'success',
                  title: 'Login Berhasil',
                  showConfirmButton: false,
                  timer: 1500
                }).then(function() {
                  window.location.href = 'maneger/index.php';
                });
              </script>";
        exit();
      }
    } else {
      echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js'></script>
            <script>
              Swal.fire({
                icon: 'error',
                title: 'PASSWORD ATAU USERNAME SALAH',
                showConfirmButton: false,
                timer: 1500
              }).then(function() {
                window.location.href = 'login.php';
              });
            </script>";
      exit();
    }
  }
  ?>




</body>

</html>